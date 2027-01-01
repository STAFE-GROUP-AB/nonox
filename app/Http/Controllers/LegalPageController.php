<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\Landing\LandingPage;
use App\Support\Legal\Operator;
use App\Support\Status\SecurityPolicy;
use App\Support\Status\SecurityTxt;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The legal documents of the hosted service: privacy policy, terms, data
 * processing agreement and sub-processors. The texts live in docs/juridik
 * as Markdown, so they are versioned and reviewed like the rest of the
 * documentation; placeholders such as {foretag} are filled in from
 * config('app.landing').
 */
class LegalPageController
{
    /**
     * The terms and the data processing agreement (and the sub-processor
     * list and the self-hosting page, which follow them). A company accepts
     * VERSION when it is created (companies.agreement_version,
     * CreateCompany), so new customers are on it from EFFECTIVE_NEW, the day
     * it is published. Existing customers get the notice the same day and are
     * on it from EFFECTIVE, 60 days later (villkor §12); until then their
     * earlier version applies, unless they accept VERSION early where a
     * feature asks for it (AgreementVersion, Stripe in NONOX Connect).
     * Owner decision 2026-11-17: 1.9 for new customers from 2026-12-05 and
     * for existing customers from 2027-02-03 (after 1.8 from 2027-01-18).
     */
    public const string VERSION = '1.9';

    public const string EFFECTIVE = '2027-02-03';

    public const string EFFECTIVE_NEW = '2026-12-05';

    /**
     * The privacy policy has a version of its own: it is information, not an
     * agreement, has no notice period (it says the latest version is always
     * on the website) and applies from the day it is published. 1.9 adds
     * Stripe in NONOX Connect, published with terms 1.9.
     */
    public const string PRIVACY_VERSION = '1.9';

    public const string PRIVACY_EFFECTIVE = '2026-12-05';

    /** Swedish month names, whatever the locale of the request. */
    private const array MONTHS = ['januari', 'februari', 'mars', 'april', 'maj', 'juni', 'juli', 'augusti', 'september', 'oktober', 'november', 'december'];

    /**
     * Earlier versions kept readable while they still apply to someone
     * (docs/juridik/arkiv/<version>/<file>.md): frozen copies of the text as
     * published. Only the operator's details are placeholders, filled in from
     * that version's own configuration (app.landing.archived_operators), so a
     * later change of operator never changes them and no operator is named
     * in the repository. Newest first.
     */
    public const array ARCHIVE = [
        '1.8' => ['terms', 'dpa', 'subprocessors'],
        '1.7' => ['terms', 'dpa', 'subprocessors'],
    ];

    /** Document => the route of its earlier versions. */
    private const array ARCHIVE_ROUTES = [
        'terms' => 'legal.termsVersion',
        'dpa' => 'legal.dpaVersion',
        'subprocessors' => 'legal.subprocessorsVersion',
    ];

    /** Route name => file in docs/juridik and page title. */
    public const array DOCUMENTS = [
        'privacy' => ['file' => 'integritetspolicy', 'title' => 'Integritetspolicy'],
        'terms' => ['file' => 'villkor', 'title' => 'Allmänna villkor'],
        'dpa' => ['file' => 'personuppgiftsbitradesavtal', 'title' => 'Personuppgiftsbiträdesavtal'],
        'subprocessors' => ['file' => 'underbitraden', 'title' => 'Underbiträden'],
        'selfHosting' => ['file' => 'egen-drift', 'title' => 'NONOX i egen drift'],
        'accessibility' => ['file' => 'tillganglighet', 'title' => 'Tillgänglighetsredogörelse'],
        'securityPolicy' => ['file' => 'sakerhetspolicy', 'title' => 'Säkerhetspolicy'],
    ];

    public function __invoke(string $document): View
    {
        abort_if($document === 'securityPolicy' && ! SecurityPolicy::published(), 404);

        $meta = self::DOCUMENTS[$document];

        return view('start.legal', [
            ...LandingPage::data(),
            'html' => self::html($document),
            'pageTitle' => "{$meta['title']} – NONOX",
            'pageDescription' => "{$meta['title']} för tjänsten NONOX.",
        ]);
    }

    /** An earlier version of the terms, the DPA or the sub-processor list (route version "1-8"). */
    public function archived(Request $request): View
    {
        // Read by name: Laravel passes route parameters and defaults by position.
        $document = (string) $request->route('document');
        $version = str_replace('-', '.', (string) $request->route('version'));
        abort_unless(in_array($document, self::ARCHIVE[$version] ?? [], true), 404);

        $meta = self::DOCUMENTS[$document];

        return view('start.legal', [
            ...LandingPage::data(),
            'html' => self::archivedHtml($document, $version),
            'pageTitle' => "{$meta['title']}, version {$version} – NONOX",
            'pageDescription' => "{$meta['title']} för tjänsten NONOX, tidigare version {$version}.",
        ]);
    }

    /** The placeholders an archived text may hold: the operator's details and nothing else. */
    public const array ARCHIVE_PLACEHOLDERS = ['{foretag}', '{orgnr}', '{adress}', '{epost}'];

    /** The frozen text, with only the operator of that version filled in. */
    public static function archivedHtml(string $document, string $version): string
    {
        $markdown = (string) file_get_contents(base_path("docs/juridik/arkiv/{$version}/".self::DOCUMENTS[$document]['file'].'.md'));

        // Read the whole map: a version such as "1.8" has a dot, which config() would take as a nested key.
        /** @var array<string, array{name?: ?string, org_number?: ?string, address?: ?string, email?: ?string}> $operators */
        $operators = (array) config('app.landing.archived_operators', []);
        $operator = $operators[$version] ?? [];

        $markdown = self::fillOperator(
            $markdown,
            (string) ($operator['name'] ?? ''),
            (string) ($operator['org_number'] ?? ''),
            (string) ($operator['address'] ?? ''),
            (string) ($operator['email'] ?? ''),
        );

        return Str::markdown($markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    /**
     * Fills in the operator: the name, or the neutral "driftbolaget" when
     * none is configured; an empty organisation number or address is left out
     * together with its brackets or comma.
     */
    private static function fillOperator(string $markdown, string $name, string $orgnr, string $address, string $email): string
    {
        $markdown = $orgnr === '' ? str_replace([' ({orgnr})', ', {orgnr}'], '', $markdown) : $markdown;
        $markdown = $address === '' ? str_replace(', {adress}', '', $markdown) : $markdown;

        return strtr($markdown, [
            '{foretag}' => $name !== '' ? $name : 'driftbolaget',
            '{orgnr}' => $orgnr !== '' ? "org.nr {$orgnr}" : '',
            '{adress}' => $address,
            '{epost}' => $email !== '' ? $email : 'kontaktuppgifterna på webbplatsen',
        ]);
    }

    /** The "Tidigare versioner" line under the heading; empty for a document without earlier versions. */
    public static function earlierVersions(string $document): string
    {
        if (! isset(self::ARCHIVE_ROUTES[$document])) {
            return '';
        }

        $links = [];

        // Every archived version holds all three documents that have an archive route.
        foreach (array_keys(self::ARCHIVE) as $version) {
            $links[] = "[{$version}](".route(self::ARCHIVE_ROUTES[$document], ['version' => str_replace('.', '-', (string) $version)]).')';
        }

        return 'Tidigare versioner: '.implode(', ', $links).'.';
    }

    public static function html(string $document): string
    {
        $markdown = (string) file_get_contents(base_path('docs/juridik/'.self::DOCUMENTS[$document]['file'].'.md'));
        $markdown = $document === 'securityPolicy' ? SecurityPolicy::filter($markdown) : $markdown;
        $markdown = (string) preg_replace('/<!--.*?-->/s', '', $markdown);
        $markdown = self::fillOperator(
            $markdown,
            (string) config('app.landing.company_name'),
            (string) config('app.landing.org_number'),
            (string) config('app.landing.company_address'),
            (string) config('app.landing.privacy_email'),
        );

        return Str::markdown(strtr($markdown, self::placeholders($document)), ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    /**
     * The line under a document's heading: from which day it applies, and
     * for the terms set separately for new and for existing customers.
     */
    public static function validity(string $document): string
    {
        if ($document === 'privacy') {
            return 'gäller från '.self::longDate(self::PRIVACY_EFFECTIVE);
        }

        // Information pages that no one accepts: they apply from the day they are published.
        if (! in_array($document, ['terms', 'dpa'], true)) {
            return 'gäller från '.self::longDate(self::EFFECTIVE_NEW);
        }

        return 'gäller för nya kunder från '.self::longDate(self::EFFECTIVE_NEW).' och för befintliga kunder från '.self::longDate(self::EFFECTIVE);
    }

    /** 2026-12-05 => "5 december 2026". */
    public static function longDate(string $date): string
    {
        $day = CarbonImmutable::parse($date);

        return $day->day.' '.self::MONTHS[$day->month - 1].' '.$day->year;
    }

    /** The contact shown in the security policy: the one in security.txt, without mailto:. */
    private static function securityContact(): string
    {
        $contact = SecurityTxt::contact();

        return $contact === null ? 'kontaktuppgifterna på sidan Säkerhet och regelverk' : (string) preg_replace('/^mailto:/', '', $contact);
    }

    /** @return array<string, string> */
    public static function placeholders(string $document = ''): array
    {
        // The operator of the day: the installation's own, or the new one from the change of operator's all_from (Operator).
        $operator = Operator::for(null, CarbonImmutable::now(Operator::TIMEZONE));
        $company = $operator['name'];
        $orgnr = $operator['org_number'];
        $email = $operator['email'];
        $address = $operator['address'];

        return [
            '{foretag}' => $company !== '' ? $company : 'driftbolaget',
            '{orgnr}' => $orgnr !== '' ? "org.nr {$orgnr}" : '',
            '{epost}' => $email !== '' ? $email : 'kontaktuppgifterna på webbplatsen',
            '{adress}' => $address,
            '{webbplats}' => url('/'),
            '{version}' => $document === 'privacy' ? self::PRIVACY_VERSION : self::VERSION,
            '{datum}' => $document === 'privacy' ? self::PRIVACY_EFFECTIVE : self::EFFECTIVE,
            '{giltighet}' => self::validity($document),
            '{tidigare}' => self::earlierVersions($document),
            '{session}' => (string) config('session.lifetime'),
            '{pub}' => route('legal.dpa'),
            '{integritet}' => route('legal.privacy'),
            '{underbitraden}' => route('legal.subprocessors'),
            '{cookies}' => route('cookies'),
            '{villkor}' => route('legal.terms'),
            '{egendrift}' => route('legal.selfHosting'),
            '{sakerhet}' => route('security'),
            '{sakerhetskontakt}' => self::securityContact(),
            '{sakerhetstxt}' => SecurityTxt::baseUrl().'/.well-known/security.txt',
            '{status}' => SecurityTxt::baseUrl().route('status', [], false),
            '{tillganglighet}' => route('legal.accessibility'),
        ];
    }
}
