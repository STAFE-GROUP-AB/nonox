<?php

declare(strict_types=1);

namespace App\Models;

use App\Domain\Company\AccountingMethod;
use App\Domain\Company\Industry;
use App\Domain\Company\LegalForm;
use App\Domain\Company\ReportingFramework;
use App\Domain\Company\VatExemption;
use App\Domain\Company\VatPeriod;
use App\Domain\Payables\PaymentBank;
use App\Domain\Pricing\PriceFloorPolicy;
use App\Support\Branding\FirmBranding;
use App\Support\Demo\DemoMode;
use App\Support\Hq\OperatorSync;
use App\Support\Tenancy\ArchivedCompany;
use Carbon\CarbonImmutable;
use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Laravel\Jetstream\Events\TeamCreated;
use Laravel\Jetstream\Events\TeamDeleted;
use Laravel\Jetstream\Events\TeamUpdated;
use Laravel\Jetstream\Team as JetstreamTeam;

/**
 * A company is a Jetstream team (AGENTS.md §3). The table stays `teams`.
 *
 * @property LegalForm $legal_form
 * @property ?string $logo_path
 * @property bool $require_passkeys
 * @property ?string $brand_color
 * @property ?string $brand_accent_color
 * @property bool $is_accounting_firm
 * @property bool $firm_brand_for_clients
 * @property ?int $accounting_firm_id
 * @property ?CarbonImmutable $accounting_firm_linked_at
 * @property AccountingMethod $accounting_method
 * @property VatPeriod $vat_period
 * @property ?VatExemption $vat_exemption why the company is not registered for VAT (#51)
 * @property bool $turnover_over_40_msek
 * @property ?int $preliminary_tax_monthly_ore the monthly debited preliminary tax from the company's decision, entered by the company (Momsbufferten)
 * @property bool $oss_elected
 * @property ?CarbonImmutable $oss_elected_from
 * @property bool $eu_sales_quarterly_goods Skatteverket's decision: periodisk sammanställning for goods per quarter (SFL 35 kap. 4 §, #65)
 * @property ?CarbonImmutable $eu_sales_quarterly_goods_from the first day of the quarter the decision applies from
 * @property ReportingFramework $reporting_framework
 * @property ?CarbonImmutable $k2_conditions_confirmed_at when the K2 conditions of BFNAR 2025:2 were confirmed (owner decision 16)
 * @property ?int $k2_conditions_confirmed_by
 * @property int $fiscal_year_start_month
 * @property ?CarbonImmutable $locked_until_date
 * @property ?CarbonImmutable $archived_at
 * @property bool $is_test_company
 * @property bool $separate_supplier_approval
 * @property ?int $min_contribution_bp the lowest contribution margin of a sale in basis points; null = no floor (ADR-082 §9)
 * @property PriceFloorPolicy $price_floor_policy what a manual price under that floor does
 * @property ?PaymentBank $payment_bank
 * @property ?string $bank_agreement_id
 * @property ?string $operator_key the operator the company explicitly accepted before a change of operator applies to all (App\Support\Legal\Operator)
 * @property ?CarbonImmutable $operator_change_accepted_at
 * @property ?int $operator_change_accepted_by
 * @property ?array<int, array{0: int, 1: int}> $asset_acquisition_accounts
 * @property ?int $asset_small_value_threshold_ore
 * @property ?Industry $industry what the company does, for Företagsguiden (ADR-051)
 * @property ?CarbonImmutable $started_on the day the company started; not asked for until stage 2 of Företagsguiden (ADR-051)
 * @property bool $guide_enabled whether Företagsguiden is shown in the app
 * @property bool $mileage_log_enabled whether the mileage log (körjournal, ADR-072) is shown; off by default
 */
class Company extends JetstreamTeam
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    protected $table = 'teams';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'personal_team',
        'org_number',
        'legal_form',
        'legal_name',
        'vat_number',
        'address_line1',
        'address_line2',
        'postal_code',
        'city',
        'country',
        'email',
        'phone',
        'website',
        'fiscal_year_start_month',
        'accounting_method',
        'vat_period',
        'vat_registered',
        'vat_exemption',
        'turnover_over_40_msek',
        'reporting_framework',
        'bas_version',
        'f_skatt',
        'preliminary_tax_monthly_ore',
        'employer_registered',
        'base_currency',
        'bankgiro',
        'plusgiro',
        'iban',
        'bic',
        'logo_path',
        'brand_color',
        'brand_accent_color',
        'industry',
        'guide_enabled',
        'mileage_log_enabled',
    ];

    /** @var array<string, mixed> */
    protected $attributes = [
        'guide_enabled' => true,
        'mileage_log_enabled' => false,
    ];

    /** @var array<string, class-string> */
    protected $dispatchesEvents = [
        'created' => TeamCreated::class,
        'updated' => TeamUpdated::class,
        'deleted' => TeamDeleted::class,
    ];

    /**
     * Whether the company is registered for VAT: the settings keep a VAT
     * period other than none for a registered company.
     */
    public function isVatRegistered(): bool
    {
        return $this->vat_registered && $this->vat_period !== VatPeriod::None;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'personal_team' => 'boolean',
            'legal_form' => LegalForm::class,
            'accounting_method' => AccountingMethod::class,
            'vat_period' => VatPeriod::class,
            'reporting_framework' => ReportingFramework::class,
            'vat_registered' => 'boolean',
            'vat_exemption' => VatExemption::class,
            'turnover_over_40_msek' => 'boolean',
            'oss_elected' => 'boolean',
            'oss_elected_from' => 'immutable_date',
            'eu_sales_quarterly_goods' => 'boolean',
            'eu_sales_quarterly_goods_from' => 'immutable_date',
            'f_skatt' => 'boolean',
            'preliminary_tax_monthly_ore' => 'integer',
            'employer_registered' => 'boolean',
            'separate_supplier_approval' => 'boolean',
            'min_contribution_bp' => 'integer',
            'price_floor_policy' => PriceFloorPolicy::class,
            'require_passkeys' => 'boolean',
            'is_accounting_firm' => 'boolean',
            'firm_brand_for_clients' => 'boolean',
            'accounting_firm_id' => 'integer',
            'accounting_firm_linked_at' => 'immutable_datetime',
            'payment_bank' => PaymentBank::class,
            'fiscal_year_start_month' => 'integer',
            'locked_until_date' => 'immutable_date',
            'archived_at' => 'immutable_datetime',
            'operator_change_accepted_at' => 'immutable_datetime',
            'operator_change_accepted_by' => 'integer',
            'k2_conditions_confirmed_at' => 'immutable_datetime',
            'is_test_company' => 'boolean',
            'asset_acquisition_accounts' => 'array',
            'asset_small_value_threshold_ore' => 'integer',
            'industry' => Industry::class,
            'started_on' => 'immutable_date',
            'guide_enabled' => 'boolean',
            'mileage_log_enabled' => 'boolean',
        ];
    }

    /**
     * Jetstream's own relations (members, invitations, the user's companies)
     * derive their keys from this and expect the `team_id` columns in
     * `team_user` and `team_invitations`. Domain tables use `company_id`, so
     * relations to them must name `company_id` explicitly.
     */
    public function getForeignKey(): string
    {
        return 'team_id';
    }

    /**
     * Jetstream's check, without regard to case: Anna@Firma.se and
     * anna@firma.se are the same person (security review 2026-11-01).
     *
     * @return bool
     */
    public function hasUserWithEmail(string $email)
    {
        $email = User::normaliseEmail($email);

        return $this->allUsers()->contains(fn (User $user): bool => User::normaliseEmail($user->email) === $email);
    }

    /**
     * The first day of the fiscal year in words, e.g. "1 januari".
     */
    public function fiscalYearStartLabel(): string
    {
        $months = [
            __('januari'), __('februari'), __('mars'), __('april'), __('maj'), __('juni'),
            __('juli'), __('augusti'), __('september'), __('oktober'), __('november'), __('december'),
        ];

        return '1 '.$months[$this->fiscal_year_start_month - 1];
    }

    /**
     * An archived company is read-only (AGENTS.md §3.5, ADR-024): see
     * ArchivedCompany for what that means and where it is enforced.
     */
    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * A test company (Testföretag, ADR-032): demo data for trying NONOX and
     * its API, never real bookkeeping. Its documents are never e-mailed.
     */
    public function isTestCompany(): bool
    {
        return (bool) $this->is_test_company;
    }

    /**
     * Real companies only, for statistics and billing.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeWithoutTestCompanies(Builder $query): Builder
    {
        return $query->where('is_test_company', false);
    }

    /**
     * The accounting firm whose brand the company shows its own people
     * (ADR-030). Branding only: it gives the firm no access.
     *
     * @return BelongsTo<Company, $this>
     */
    public function accountingFirm(): BelongsTo
    {
        return $this->belongsTo(self::class, 'accounting_firm_id');
    }

    /**
     * The companies that show this firm's brand (ADR-030).
     *
     * @return HasMany<Company, $this>
     */
    public function firmClients(): HasMany
    {
        return $this->hasMany(self::class, 'accounting_firm_id');
    }

    protected static function booted(): void
    {
        // Every company made in the demo database is a test company from the start (ADR-077), not flagged afterwards.
        static::creating(function (self $company): void {
            if (($company->getConnectionName() ?? DB::getDefaultConnection()) === DemoMode::CONNECTION) {
                $company->is_test_company = true;
            }
        });

        static::saved(function (self $company): void {
            ArchivedCompany::forget($company->id);
            FirmBranding::forgetIfChanged($company);
        });

        // The operator company's customer register follows the companies of the installation (ADR-044).
        static::created(fn (self $company) => OperatorSync::companySaved($company, true));
        static::updated(fn (self $company) => OperatorSync::companySaved($company, false));
    }
}
