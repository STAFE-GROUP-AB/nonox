<?php

declare(strict_types=1);

namespace App\Support\Legal;

use App\Models\Company;
use App\Models\User;
use App\Support\Audit\Audit;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/**
 * Which company operates NONOX for a customer on a given date, when the
 * hosted service changes operator (config app.operator_switch).
 *
 * The installation's own operator (app.landing.*) is the default and is
 * never chosen by hand. Before opt_in_from everyone is on the default; from
 * opt_in_from a company that has explicitly accepted the change is on the
 * new operator; from all_from every company is. Dates are compared as
 * calendar days in Europe/Stockholm, and the caller passes the date that
 * matters (a document's date, or today), never a time of day.
 *
 * companies.operator_key holds the key a company explicitly accepted; it is
 * not the operator that applies (that follows from the key and the dates).
 */
final class Operator
{
    public const string TIMEZONE = 'Europe/Stockholm';

    /** The version of the acceptance text (Cecilia's text 2, 2027-01-01), kept with each acceptance. */
    public const string ACCEPTANCE_TEXT_VERSION = '2027-01-01';

    /**
     * The configured change, or null when there is none.
     *
     * @return array{to: string, opt_in_from: string, all_from: string}|null
     */
    public static function change(): ?array
    {
        $switch = config('app.operator_switch');

        if (! is_array($switch) || empty($switch['to'])) {
            return null;
        }

        $to = (string) $switch['to'];
        self::details($to);

        $optInFrom = self::configuredDate($switch, 'opt_in_from');
        $allFrom = self::configuredDate($switch, 'all_from');

        if ($optInFrom >= $allFrom) {
            throw new InvalidArgumentException("app.operator_switch.opt_in_from [{$optInFrom}] must be before all_from [{$allFrom}].");
        }

        return [
            'to' => $to,
            'opt_in_from' => $optInFrom,
            'all_from' => $allFrom,
        ];
    }

    /**
     * A date in app.operator_switch as Y-m-d. An empty or malformed value is a
     * configuration error: parsing it would silently mean today, and would
     * put every company on the new operator.
     *
     * @param  array<string, mixed>  $switch
     */
    private static function configuredDate(array $switch, string $field): string
    {
        $value = $switch[$field] ?? null;
        $date = is_string($value) ? CarbonImmutable::createFromFormat('!Y-m-d', $value, self::TIMEZONE) : null;

        if (! $date instanceof CarbonImmutable || $date->toDateString() !== $value) {
            throw new InvalidArgumentException("app.operator_switch.{$field} must be a date as Y-m-d.");
        }

        return $value;
    }

    /** The operator key on that date, or null for the installation's own operator. */
    public static function keyFor(?Company $company, DateTimeInterface $date): ?string
    {
        $change = self::change();

        if ($change === null) {
            return null;
        }

        $day = self::day($date);

        if ($day >= $change['all_from']) {
            return $change['to'];
        }

        if ($company !== null && $company->operator_key === $change['to'] && $day >= $change['opt_in_from']) {
            return $change['to'];
        }

        return null;
    }

    /**
     * The operator's name, org number, address and email on that date.
     *
     * @return array{name: string, org_number: string, address: string, email: string}
     */
    public static function for(?Company $company, DateTimeInterface $date): array
    {
        $key = self::keyFor($company, $date);

        if ($key === null) {
            return [
                'name' => (string) config('app.landing.company_name'),
                'org_number' => (string) config('app.landing.org_number'),
                'address' => (string) config('app.landing.company_address'),
                'email' => (string) config('app.landing.privacy_email'),
            ];
        }

        $operator = self::details($key);

        return [
            'name' => $operator['name'],
            'org_number' => $operator['org_number'],
            'address' => $operator['address'],
            'email' => $operator['email'],
        ];
    }

    /**
     * A configured operator by key; an unknown key is a configuration error.
     *
     * @return array{name: string, short_name: string, org_number: string, address: string, email: string, agreement_url: string}
     */
    public static function details(string $key): array
    {
        $operator = config("app.operators.{$key}");

        if (! is_array($operator)) {
            throw new InvalidArgumentException("Unknown operator [{$key}] in app.operator_switch.");
        }

        $name = (string) ($operator['name'] ?? '');

        return [
            'name' => $name,
            'short_name' => (string) (($operator['short_name'] ?? '') ?: $name),
            'org_number' => (string) ($operator['org_number'] ?? ''),
            'address' => (string) ($operator['address'] ?? ''),
            'email' => (string) ($operator['email'] ?? ''),
            'agreement_url' => (string) ($operator['agreement_url'] ?? ''),
        ];
    }

    /**
     * Whether the company has to accept the change before a service only the
     * new operator provides (the Skatteverket connection): on the hosted
     * service, between opt_in_from and all_from, not yet accepted.
     */
    public static function requiresOptIn(Company $company): bool
    {
        if (! config('app.landing.hosted')) {
            return false;
        }

        $change = self::change();

        if ($change === null) {
            return false;
        }

        $today = self::day(CarbonImmutable::now(self::TIMEZONE));

        if ($today < $change['opt_in_from'] || $today >= $change['all_from']) {
            return false;
        }

        return $company->operator_key !== $change['to'];
    }

    /**
     * Records that the company accepted the change from today. Called inside
     * the caller's transaction: the company row is locked and read again, so
     * two acceptances at once write one entry. The audit entry (which also
     * keeps the IP address and user agent) holds keys, the text version and a
     * fixed code only. Returns false when the company had already accepted.
     */
    public static function accept(Company $company, User $user, string $via): bool
    {
        $change = self::change();

        if ($change === null) {
            throw new InvalidArgumentException('No change of operator is configured.');
        }

        $locked = Company::query()->whereKey($company->getKey())->lockForUpdate()->firstOrFail();

        if ($locked->operator_key === $change['to']) {
            return false;
        }

        $previous = $locked->operator_key;

        $locked->forceFill([
            'operator_key' => $change['to'],
            'operator_change_accepted_at' => now(),
            'operator_change_accepted_by' => $user->id,
        ])->save();

        Audit::record('company.operator_change_accepted', $locked, [
            'from' => $previous,
            'to' => $change['to'],
            'via' => $via,
            'text_version' => self::ACCEPTANCE_TEXT_VERSION,
        ], $locked, $user);

        return true;
    }

    private static function day(DateTimeInterface $date): string
    {
        return CarbonImmutable::instance($date)->setTimezone(self::TIMEZONE)->toDateString();
    }
}
