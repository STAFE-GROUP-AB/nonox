<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'NONOX Ekonomisystem'),

    /*
    | Major and minor version. The build number from nonox:build-info is
    | appended (0.9.117) and written into exported files, such as SIE #PROGRAM.
    | The stage is shown next to it while it is set.
    */

    'version' => '0.9',

    'stage' => env('NONOX_STAGE', 'Öppen beta'),

    /*
    | The public landing page at "/" for visitors who are not signed in. Turn
    | it off on an installation that only its own users visit; they then see
    | the sign-in page. Links left empty fall back to the GitHub repository,
    | or are left out of the page.
    */

    'landing' => [
        'enabled' => (bool) env('NONOX_LANDING_PAGE', true),
        // The installation is the service hosted by the company above: new companies accept its terms and data processing agreement.
        'hosted' => (bool) env('NONOX_HOSTED', false),
        'github_url' => env('NONOX_GITHUB_URL'),
        'github_repository' => env('NONOX_GITHUB_REPOSITORY', 'STAFE-GROUP-AB/nonox'),
        'migration_guide_url' => env('NONOX_MIGRATION_GUIDE_URL'),
        'docs_url' => env('NONOX_DOCS_URL'),
        'api_url' => env('NONOX_API_DOCS_URL'),
        'contact_url' => env('NONOX_CONTACT_URL'),
        'terms_url' => env('NONOX_TERMS_URL'),
        'privacy_url' => env('NONOX_PRIVACY_URL'),
        'company_name' => env('NONOX_COMPANY_NAME'),
        'org_number' => env('NONOX_COMPANY_ORG_NUMBER'),
        'privacy_email' => env('NONOX_PRIVACY_EMAIL'),
        'security_email' => env('NONOX_SECURITY_EMAIL'),
        // The public security policy page, off until the hosted service's lawyer has read its safe-harbour text (ADR-078).
        'security_policy_published' => (bool) env('NONOX_SECURITY_POLICY_PUBLISHED', false),
        'company_address' => env('NONOX_COMPANY_ADDRESS'),
        /*
        | The operator named in each archived version of the terms, the data
        | processing agreement and the sub-processor list
        | (docs/juridik/arkiv/<version>), as it was when that version was
        | published. Set per version, so a later change of operator never
        | changes an earlier text. Left empty, the texts say "driftbolaget".
        */
        'archived_operators' => [
            '1.9' => [
                'name' => env('NONOX_OPERATOR_1_9_NAME'),
                'org_number' => env('NONOX_OPERATOR_1_9_ORG_NUMBER'),
                'address' => env('NONOX_OPERATOR_1_9_ADDRESS'),
                'email' => env('NONOX_OPERATOR_1_9_EMAIL'),
            ],
            '1.8' => [
                'name' => env('NONOX_OPERATOR_1_8_NAME'),
                'org_number' => env('NONOX_OPERATOR_1_8_ORG_NUMBER'),
                'address' => env('NONOX_OPERATOR_1_8_ADDRESS'),
                'email' => env('NONOX_OPERATOR_1_8_EMAIL'),
            ],
            '1.7' => [
                'name' => env('NONOX_OPERATOR_1_7_NAME'),
                'org_number' => env('NONOX_OPERATOR_1_7_ORG_NUMBER'),
                'address' => env('NONOX_OPERATOR_1_7_ADDRESS'),
                'email' => env('NONOX_OPERATOR_1_7_EMAIL'),
            ],
        ],
    ],

    /*
    | Operators other than the installation's own (app.landing.company_name
    | and the rest, the "default" operator), by key. A company is on one of
    | them only through operator_switch below (App\Support\Legal\Operator).
    */

    'operators' => [
        'grantpilot' => [
            'name' => env('NONOX_OPERATOR_GRANTPILOT_NAME'),
            'short_name' => env('NONOX_OPERATOR_GRANTPILOT_SHORT_NAME'),
            'org_number' => env('NONOX_OPERATOR_GRANTPILOT_ORG_NUMBER'),
            'address' => env('NONOX_OPERATOR_GRANTPILOT_ADDRESS'),
            'email' => env('NONOX_OPERATOR_GRANTPILOT_EMAIL'),
            'agreement_url' => env('NONOX_OPERATOR_GRANTPILOT_AGREEMENT_URL'),
        ],
    ],

    /*
    | A change of operator on this installation, or null (self-hosted, or no
    | change planned). From opt_in_from a company that has explicitly accepted
    | the change is on the new operator; from all_from every company is.
    | Owner decision 2027-01-01 for the hosted service: GrantPilot AB,
    | 2027-02-01 for the Skatteverket service with acceptance, 2027-03-02 for
    | all after the notice under the terms §12.
    */

    'operator_switch' => env('NONOX_OPERATOR_SWITCH_TO') ? [
        'to' => env('NONOX_OPERATOR_SWITCH_TO'),
        'opt_in_from' => env('NONOX_OPERATOR_SWITCH_OPT_IN_FROM'),
        'all_from' => env('NONOX_OPERATOR_SWITCH_ALL_FROM'),
    ] : null,

    /*
    | The user manual at /manual (ADR-036): Markdown articles in this folder,
    | with avsnitt.yaml naming the sections. Shown whenever the public pages
    | are; the tests point it at a small fixture manual.
    */

    'manual' => [
        'path' => env('NONOX_MANUAL_PATH') ?: base_path('docs/manual/sv'),
    ],

    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'Europe/Stockholm',
    'locale' => env('APP_LOCALE', 'sv'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'sv_SE'),

    /*
     * Optional. Locally the login form is prefilled with this address, or with
     * the first user's address when it is empty (ADR-000). Also used by the
     * developer demo seeder. Set it in .env, never in code.
     */
    'admin_email' => env('ADMIN_EMAIL'),
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],
];
