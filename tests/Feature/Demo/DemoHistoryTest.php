<?php

declare(strict_types=1);

use App\Actions\Demo\CreateDemo;
use App\Domain\Accounting\StaleOpeningBalances;
use App\Domain\Accounting\VoucherStatus;
use App\Models\Company;
use App\Models\FiscalYear;
use App\Models\Invoice;
use App\Models\OpeningBalance;
use App\Models\SupplierInvoice;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherRow;
use App\Modules\Inventory\Models\StockMovement;
use App\Support\Demo\DemoCatalog;
use App\Support\Demo\DemoMode;
use App\Support\Tenancy\CurrentCompany;
use Carbon\CarbonImmutable;
use Database\Seeders\Demo\DemoCompanyBuilder;
use Tests\Support\Demo;

/*
 * The bookkeeping a demo has behind it on any day of the year (ADR-077,
 * addendum 2027-01-01). A demo always starts on 1 January of last year, so a
 * visitor sees at least twelve whole months of it, whatever the date.
 */

const DEMO_INDUSTRIES = [
    'bokforing-for-cafeer',
    'bokforing-for-restauranger',
    'bokforing-for-hantverkare',
    'bokforing-for-tillverkande-foretag',
    'bokforing-for-konsulter',
    'bokforing-for-butiker',
    'bokforing-for-frisorer',
];

beforeEach(function () {
    Demo::enable();

    // The demo's cache table keeps expiration as a 32-bit integer, which "forever" (ten years from now) passes from
    // 19 January 2028. That is a limit of the table and not of the bookkeeping tested here, so the cache is in memory.
    config(['cache.stores.demo' => ['driver' => 'array']]);
});

/** Builds the industry's demo at 10:00 on $today and runs $check in the demo company. */
function demoOn(string $today, string $industry, Closure $check): void
{
    test()->travelTo(CarbonImmutable::parse("{$today} 10:00", 'Europe/Stockholm'));
    $guest = app(CreateDemo::class)($industry, CarbonImmutable::now()->addHours(2));

    DemoMode::onDemoConnection(function () use ($guest, $check): void {
        $company = Company::query()->findOrFail(User::query()->findOrFail($guest->id)->current_team_id);
        CurrentCompany::run($company, fn () => $check($company));
    });
}

/**
 * Checks that each of the twelve months before the one $today is in has posted
 * vouchers, sales on the revenue accounts and costs, and that debit equals credit.
 */
function expectTwelveMonthsOfBookkeeping(string $today): void
{
    $thisMonth = CarbonImmutable::parse($today)->startOfMonth();

    foreach (range(12, 1) as $monthsAgo) {
        $month = $thisMonth->subMonths($monthsAgo);
        $rows = fn (int $from, int $to) => VoucherRow::query()
            ->join('vouchers', 'vouchers.id', '=', 'voucher_rows.voucher_id')
            ->join('accounts', 'accounts.id', '=', 'voucher_rows.account_id')
            ->where('vouchers.status', VoucherStatus::Posted->value)
            ->whereBetween('vouchers.voucher_date', [$month->toDateString(), $month->endOfMonth()->toDateString()])
            ->whereBetween('accounts.number', [$from, $to]);
        $name = $month->format('Y-m');

        expect((int) $rows(3000, 3999)->sum('credit_ore'))->toBeGreaterThan(0, "No sales in {$name}")
            ->and((int) $rows(4000, 7999)->sum('debit_ore'))->toBeGreaterThan(0, "No costs in {$name}")
            ->and((int) $rows(1000, 8999)->sum('debit_ore'))->toBe((int) $rows(1000, 8999)->sum('credit_ore'), "Debit and credit differ in {$name}");
    }
}

it('always starts last year, whatever the date', function (string $today, int $year) {
    expect(DemoCompanyBuilder::firstYear(CarbonImmutable::parse($today)))->toBe($year);
})->with([
    ['2026-12-31', 2025],
    ['2027-01-01', 2026],
    ['2027-11-05', 2026],
    ['2027-11-06', 2026],
    ['2027-11-20', 2026],
    ['2027-12-31', 2026],
    ['2028-02-29', 2027],
    ['2028-12-31', 2027],
    ['2029-01-01', 2028],
]);

it('has whole fiscal years of bookkeeping up to yesterday, and nothing after today', function (string $today, array $years, string $last) {
    demoOn($today, 'bokforing-for-frisorer', function () use ($today, $years, $last): void {
        $fiscalYears = FiscalYear::query()->orderBy('start_date')->get();

        expect($fiscalYears->map(fn (FiscalYear $year): array => [$year->start_date->toDateString(), $year->end_date->toDateString()])->all())
            ->toBe(array_map(fn (int $year): array => ["{$year}-01-01", "{$year}-12-31"], $years));

        // Every posted voucher is in the year its date belongs to, from the first day to yesterday.
        $vouchers = Voucher::query()->with('fiscalYear')->get();

        expect($vouchers->count())->toBeGreaterThan(200)
            ->and($vouchers->min('voucher_date')?->toDateString())->toBe("{$years[0]}-01-01")
            ->and($vouchers->max('voucher_date')?->toDateString())->toBe($last)
            ->and($vouchers->every(fn (Voucher $voucher): bool => $voucher->voucher_date->betweenIncluded($voucher->fiscalYear->start_date, $voucher->fiscalYear->end_date)))->toBeTrue()
            ->and(Invoice::query()->where('invoice_date', '>', $today)->exists())->toBeFalse()
            ->and(SupplierInvoice::query()->where('invoice_date', '>', $today)->exists())->toBeFalse()
            ->and(OpeningBalance::query()->where('fiscal_year_id', $fiscalYears[1]->id)->exists())->toBeTrue();

        expectTwelveMonthsOfBookkeeping($today);
    });
})->with([
    '1 January' => ['2027-01-01', [2026, 2027], '2026-12-31'],
    'early January' => ['2027-01-08', [2026, 2027], '2027-01-07'],
    'late November' => ['2027-11-20', [2026, 2027], '2027-11-19'],
    '31 December' => ['2027-12-31', [2026, 2027], '2027-12-30'],
    'the day after a leap day' => ['2028-03-01', [2027, 2028], '2028-02-29'],
    '31 December of a leap year' => ['2028-12-31', [2027, 2028], '2028-12-30'],
    '1 January after a leap year' => ['2029-01-01', [2028, 2029], '2028-12-31'],
]);

it('builds every industry on 1 January with last year behind it and its balances carried forward', function (string $industry) {
    demoOn('2027-01-01', $industry, function (Company $company) use ($industry): void {
        [$last, $current] = FiscalYear::query()->orderBy('start_date')->get()->all();

        expect([$last->label(), $current->label()])->toBe(['2026', '2027'])
            ->and(Voucher::query()->where('fiscal_year_id', $last->id)->count())->toBeGreaterThan(100)
            ->and(Voucher::query()->where('voucher_date', '>', '2027-01-01')->exists())->toBeFalse()
            ->and(OpeningBalance::query()->where('fiscal_year_id', $current->id)->exists())->toBeTrue()
            // The hairdresser shows the warning about stale opening balances (OpeningBalanceExtras); no other demo has it.
            ->and(StaleOpeningBalances::compute($company))->toHaveCount($industry === 'bokforing-for-frisorer' ? 1 : 0);
    });
})->with(DEMO_INDUSTRIES);

it('has bookkeeping in every month of the preceding twelve on a late date, and correct balances', function (string $today, string $industry) {
    demoOn($today, $industry, function (Company $company) use ($today): void {
        expectTwelveMonthsOfBookkeeping($today);

        [$last, $current] = FiscalYear::query()->orderBy('start_date')->get()->all();

        // This year opens with what the balance accounts closed at last year, and the opening balances add up to zero.
        $opening = OpeningBalance::query()->where('fiscal_year_id', $current->id)->get();

        expect([$last->label(), $current->label()])->toBe(['2026', '2027'])
            ->and($opening)->not->toBeEmpty()
            ->and($opening->sum(fn (OpeningBalance $balance): int => $balance->amount_ore->ore))->toBe(0)
            ->and(StaleOpeningBalances::compute($company))->toBe([])
            ->and(Voucher::query()->where('voucher_date', '>', $today)->exists())->toBeFalse()
            ->and(Invoice::query()->where('invoice_date', '>', $today)->exists())->toBeFalse()
            ->and(SupplierInvoice::query()->where('invoice_date', '>', $today)->exists())->toBeFalse()
            ->and(StockMovement::query()->where('occurred_on', '>', $today)->exists())->toBeFalse();
    });
})->with([
    '20 November, the shop' => ['2027-11-20', 'bokforing-for-butiker'],
    '31 December, the shop' => ['2027-12-31', 'bokforing-for-butiker'],
    '31 December, the tradesman' => ['2027-12-31', 'bokforing-for-hantverkare'],
]);

it('covers every industry a visitor may choose', function () {
    expect(array_keys(DemoCatalog::industries()))->toEqualCanonicalizing(DEMO_INDUSTRIES);
});
