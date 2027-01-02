<?php

declare(strict_types=1);

namespace App\Actions\Accounting;

use App\Domain\Accounting\FiscalYearRules;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\CompanyAccountingPolicy;
use App\Models\FiscalYear;
use App\Models\OpeningBalance;
use App\Models\User;
use App\Models\Voucher;
use App\Support\Audit\Audit;
use App\Support\Tenancy\CurrentCompany;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * Adjusts the dates of a company's first fiscal year, for example when the
 * company was registered in the middle of a year (BFL 3 kap. 3 §). Only
 * possible while it is open and the company's only year, with one exception:
 * a following year that NONOX created by itself (CreateNextFiscalYear, audit
 * `via: automatic`) and that holds nothing (no vouchers, drafts included,
 * no opening balances) is no obstacle. It is removed in the same
 * transaction (`fiscal_year.removed`), and the next ordinary year is then
 * created again by the usual rules when it is due.
 *
 * TODO(T-1.2): also refuse once the year has posted vouchers.
 */
class ChangeFirstFiscalYear
{
    /** Tables whose rows mean that an automatic SIE-driven date change is no longer safe. */
    private const array SIE_IMPORT_DEPENDENCIES = [
        'vouchers',
        'voucher_number_counters',
        'opening_balances',
        'sie_imports',
        'imported_vouchers',
        'archive_packages',
        'bank_reconciliations',
        'closing_checks',
        'year_end_entries',
        'annual_reports',
        'income_tax_returns',
        'income_tax_partners',
        'deferred_tax_items',
        'k3_transitions',
        'k3_transition_items',
        'documents',
        'budget_versions',
        'boardroom_meetings',
        'stock_valuations',
    ];

    public function __construct(private readonly CreateNextFiscalYear $createNextFiscalYear) {}

    /** @param array<string, mixed> $auditContext */
    public function __invoke(User $user, FiscalYear $fiscalYear, string $startDate, string $endDate, array $auditContext = []): void
    {
        Gate::forUser($user)->authorize('update', $fiscalYear);

        $start = $this->date($startDate, 'start_date');
        $end = $this->date($endDate, 'end_date');

        CurrentCompany::run($fiscalYear->company_id, fn () => DB::transaction(function () use ($fiscalYear, $start, $end, $user, $auditContext): void {
            // The creation lock first, then the year row: the order every path takes (ADR-010, "Stale opening
            // balances"): closing, carrying forward, updating opening balances and SIE import.
            CreateNextFiscalYear::lock($fiscalYear->company_id);
            /** @var FiscalYear $fiscalYear */
            $fiscalYear = FiscalYear::query()->whereKey($fiscalYear->id)->lockForUpdate()->firstOrFail();
            $company = Company::query()->findOrFail($fiscalYear->company_id);
            $others = FiscalYear::query()->whereKeyNot($fiscalYear->id)->get();

            if (! $fiscalYear->isOpen() || $others->contains(fn (FiscalYear $other): bool => ! $this->removable($other, $fiscalYear))) {
                throw ValidationException::withMessages([
                    'start_date' => __('Bara företagets första räkenskapsår kan ändras, och bara så länge det är öppet.'),
                ]);
            }

            $problem = FiscalYearRules::problem($start, $end, mayDeviate: true, calendarYear: FiscalYearRules::requiresCalendarYear($company->legal_form));

            if ($problem !== null) {
                throw ValidationException::withMessages(['start_date' => $problem]);
            }

            foreach ($others as $other) {
                $this->remove($other, $fiscalYear, $company, $user);
            }

            $before = ['start_date' => $fiscalYear->start_date->toDateString(), 'end_date' => $fiscalYear->end_date->toDateString()];

            $fiscalYear->update(['start_date' => $start, 'end_date' => $end]);

            Audit::record('fiscal_year.changed', $fiscalYear, Audit::changes($before, [
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
            ]) + $auditContext, $fiscalYear->company_id, $user);

            $this->moveAccountingPolicies($fiscalYear, $before['start_date'], $others, $company, $user);

            if ($others->isNotEmpty()) {
                $this->createNextFiscalYear->dueFor($company, CarbonImmutable::today());
            }
        }));
    }

    /**
     * Whether the first year's dates may still change: it is open, and every
     * other year is one that removable() accepts. For the page's "Ändra
     * datum"; run in the company's scope.
     */
    public function changeable(FiscalYear $first): bool
    {
        if (! $first->isOpen()) {
            return false;
        }

        $others = FiscalYear::query()->whereKeyNot($first->id)->get();

        return $others->every(fn (FiscalYear $other): bool => $this->removable($other, $first));
    }

    /**
     * The SIE importer may align dates only on the genuinely first, pristine
     * year. Manual date changes have their own UI and must never make this
     * automatic path less conservative.
     */
    public function changeableForSieImport(FiscalYear $first): bool
    {
        if (! $this->changeable($first)
            || FiscalYear::query()->orderBy('start_date')->value('id') !== $first->id) {
            return false;
        }

        foreach (self::SIE_IMPORT_DEPENDENCIES as $table) {
            if (DB::table($table)->where('fiscal_year_id', $first->id)->exists()) {
                return false;
            }
        }

        return true;
    }

    /**
     * A year after the first one that NONOX created by itself and that
     * nothing has been entered in yet.
     */
    private function removable(FiscalYear $other, FiscalYear $first): bool
    {
        return $other->start_date->isAfter($first->end_date)
            && $other->isOpen()
            && AuditLog::query()
                ->where('company_id', $other->company_id)
                ->where('action', 'fiscal_year.created')
                ->where('subject_type', $other->getMorphClass())
                ->where('subject_id', (string) $other->id)
                ->where('payload->via', 'automatic')
                ->exists()
            && ! Voucher::query()->where('fiscal_year_id', $other->id)->exists()
            && ! OpeningBalance::query()->where('fiscal_year_id', $other->id)->exists();
    }

    private function remove(FiscalYear $other, FiscalYear $first, Company $company, User $user): void
    {
        Audit::record('fiscal_year.removed', $other, [
            'fiscal_year_id' => $other->id,
            'first_year_id' => $first->id,
            'start_date' => $other->start_date->toDateString(),
            'end_date' => $other->end_date->toDateString(),
            'reason' => 'first_year_changed',
        ], $company, $user);

        try {
            // A savepoint: anything else that refers to the year (an archive package, a bank reconciliation) stops the removal.
            DB::transaction(fn () => $other->delete());
        } catch (QueryException) {
            throw ValidationException::withMessages([
                'start_date' => __('Bara företagets första räkenskapsår kan ändras, och bara så länge det är öppet.'),
            ]);
        }
    }

    /**
     * K3 accounting policies apply from the start of a fiscal year (ADR-059,
     * addendum 2026-11-07, A.2.3): those of a removed automatic year go, and
     * those of the first year follow its new start.
     *
     * @param  Collection<int, FiscalYear>  $removed
     */
    private function moveAccountingPolicies(FiscalYear $first, string $oldStart, Collection $removed, Company $company, User $user): void
    {
        foreach ($removed as $other) {
            $rows = CompanyAccountingPolicy::query()->where('applies_from', $other->start_date->toDateString())->get();

            foreach ($rows as $row) {
                Audit::record('accounting_policy.removed', $row, [
                    'key' => $row->key->value,
                    'fiscal_year_id' => $other->id,
                    'applies_from' => $row->applies_from->toDateString(),
                    'reason' => 'first_year_changed',
                ], $company, $user);

                $row->delete();
            }
        }

        $newStart = $first->start_date->toDateString();

        if ($newStart === $oldStart) {
            return;
        }

        foreach (CompanyAccountingPolicy::query()->where('applies_from', $oldStart)->get() as $row) {
            $row->update(['applies_from' => $newStart]);

            Audit::record('accounting_policy.moved', $row, [
                'key' => $row->key->value,
                'fiscal_year_id' => $first->id,
                'from' => $oldStart,
                'to' => $newStart,
            ], $company, $user);
        }
    }

    private function date(string $value, string $field): CarbonImmutable
    {
        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $value)?->startOfDay()
                ?? throw new \InvalidArgumentException;
        } catch (\Throwable) {
            throw ValidationException::withMessages([$field => __('Datumet ska skrivas som ÅÅÅÅ-MM-DD.')]);
        }
    }
}
