<?php

declare(strict_types=1);

use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\Skatteverket\SkatteverketAuthController;
use App\Livewire\Vat\SkatteverketOperatorConsent;
use App\Mail\OperatorChangeAcceptedMail;
use App\Models\AuditLog;
use App\Support\Legal\Operator;
use App\Support\Tenancy\CurrentCompany;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\Support\Bookkeeping;

/*
 * The change of operator (owner decision 2027-01-01): GrantPilot AB runs the
 * Skatteverket connection from 2027-02-01 for a company that has explicitly
 * accepted it, and NONOX for every company from 2027-03-02. Before that the
 * installation's own operator applies. Between the dates the connection can
 * only be turned on after the owner or an admin accepts the change.
 */

beforeEach(function () {
    // Fails on an assertion, not an error, where the change of operator does not exist yet.
    expect(class_exists(Operator::class) && class_exists(SkatteverketOperatorConsent::class) && Route::has('skatteverket.operator'))->toBeTrue('The change of operator is not built.');

    config([
        'app.landing.hosted' => true,
        'app.landing.company_name' => 'Nuvarande AB',
        'app.landing.org_number' => '556000-0001',
        'app.landing.company_address' => 'Gatan 1, Staden',
        'app.landing.privacy_email' => 'nu@example.test',
        'app.operators.grantpilot' => [
            'name' => 'GrantPilot AB',
            'short_name' => 'GrantPilot',
            'org_number' => '559000-0002',
            'address' => 'Vägen 2, Orten',
            'email' => 'gp@example.test',
            'agreement_url' => 'https://example.test/avtal',
        ],
        'app.operator_switch' => ['to' => 'grantpilot', 'opt_in_from' => '2027-02-01', 'all_from' => '2027-03-02'],
        'services.skatteverket.environment' => 'test',
        'services.skatteverket.oauth_client_id' => 'oauth-id',
        'services.skatteverket.oauth_client_secret' => 'oauth-secret',
        'services.skatteverket.api_client_id' => 'gw-id',
        'services.skatteverket.api_client_secret' => 'gw-secret',
    ]);
    Http::preventStrayRequests();
    Mail::fake();
    $this->travelTo(CarbonImmutable::parse('2027-02-10 10:00:00', 'Europe/Stockholm'));
    [$this->owner, $this->company] = Bookkeeping::company();
    CurrentCompany::set($this->company);
    $this->actingAs($this->owner);
});

function opDay(string $date): CarbonImmutable
{
    return CarbonImmutable::parse($date, 'Europe/Stockholm');
}

it('keeps the own operator before all_from unless the company accepted, and from opt_in_from only then', function () {
    expect(Operator::keyFor($this->company, opDay('2027-03-01')))->toBeNull()
        ->and(Operator::keyFor($this->company, opDay('2027-03-02')))->toBe('grantpilot')
        ->and(Operator::keyFor(null, opDay('2027-03-02')))->toBe('grantpilot');

    $this->company->forceFill(['operator_key' => 'grantpilot'])->save();

    expect(Operator::keyFor($this->company, opDay('2027-01-31')))->toBeNull()
        ->and(Operator::keyFor($this->company, opDay('2027-02-01')))->toBe('grantpilot')
        ->and(Operator::for($this->company, opDay('2027-02-01'))['name'])->toBe('GrantPilot AB')
        ->and(Operator::for($this->company, opDay('2027-01-31'))['name'])->toBe('Nuvarande AB');
});

it('compares calendar days in Stockholm, not UTC', function () {
    // 23:30 UTC on 1 March is already 2 March in Stockholm.
    expect(Operator::keyFor(null, CarbonImmutable::parse('2027-03-01 23:30:00', 'UTC')))->toBe('grantpilot')
        ->and(Operator::keyFor(null, CarbonImmutable::parse('2027-03-01 22:30:00', 'UTC')))->toBeNull();
});

it('refuses an unknown operator key', function () {
    config(['app.operator_switch' => ['to' => 'okand', 'opt_in_from' => '2027-02-01', 'all_from' => '2027-03-02']]);

    Operator::keyFor(null, opDay('2027-03-02'));
})->throws(InvalidArgumentException::class);

it('refuses a missing, invalid or reversed date instead of reading it as today', function (array $dates) {
    config(['app.operator_switch' => ['to' => 'grantpilot', ...$dates]]);

    Operator::keyFor(null, opDay('2027-01-15'));
})->throws(InvalidArgumentException::class)->with([
    'all_from missing' => [['opt_in_from' => '2027-02-01', 'all_from' => null]],
    'opt_in_from empty' => [['opt_in_from' => '', 'all_from' => '2027-03-02']],
    'date that does not exist' => [['opt_in_from' => '2027-02-30', 'all_from' => '2027-03-02']],
    'opt_in_from on all_from' => [['opt_in_from' => '2027-03-02', 'all_from' => '2027-03-02']],
    'opt_in_from after all_from' => [['opt_in_from' => '2027-03-02', 'all_from' => '2027-02-01']],
]);

it('asks for the acceptance only on the hosted service, between the dates, until accepted', function () {
    expect(Operator::requiresOptIn($this->company))->toBeTrue();

    $this->travelTo(opDay('2027-01-31 12:00'));
    expect(Operator::requiresOptIn($this->company))->toBeFalse();

    $this->travelTo(opDay('2027-03-02 00:05'));
    expect(Operator::requiresOptIn($this->company))->toBeFalse();

    $this->travelTo(opDay('2027-02-10 10:00'));
    config(['app.landing.hosted' => false]);
    expect(Operator::requiresOptIn($this->company))->toBeFalse();

    config(['app.landing.hosted' => true, 'app.operator_switch' => null]);
    expect(Operator::requiresOptIn($this->company))->toBeFalse();
});

it('sends a sign-in with Skatteverket to the acceptance first, keeping where it came from', function () {
    $this->get(route('skatteverket.signIn', ['tillbaka' => '/moms', 'tjanst' => 'moms']))
        ->assertRedirect(route('skatteverket.operator', ['tillbaka' => '/moms', 'tjanst' => 'moms']));

    expect(session(SkatteverketAuthController::SESSION))->toBeNull();
});

it('lets the sign-in through once the company has accepted', function () {
    $this->company->forceFill(['operator_key' => 'grantpilot'])->save();

    $response = $this->get(route('skatteverket.signIn', ['tillbaka' => '/moms', 'tjanst' => 'moms']));

    expect($response->headers->get('Location'))->toStartWith('https://');
});

it('shows the acceptance with the box unticked and the operator from config', function () {
    $response = $this->get(route('skatteverket.operator'));
    $response
        ->assertOk()
        ->assertSee('Kopplingen till Skatteverket drivs av GrantPilot AB')
        ->assertSee('Jag godkänner avtalet med GrantPilot')
        ->assertSee('559000-0002, Vägen 2, Orten')
        ->assertSee('Knappen blir aktiv när du har godkänt avtalet.');

    preg_match('/<input id="operator_accept"[^>]*>/', $response->getContent(), $box);
    expect($box[0] ?? '')->toContain('type="checkbox"')->not->toContain('checked');
});

it('refuses to accept without the box ticked', function () {
    Livewire::test(SkatteverketOperatorConsent::class)
        ->call('confirm')
        ->assertHasErrors('accept');

    expect($this->company->fresh()->operator_key)->toBeNull();
});

it('records the acceptance once, audits it, mails the owner and goes on to sign in', function () {
    Livewire::withQueryParams(['tillbaka' => '/moms', 'tjanst' => 'moms'])
        ->test(SkatteverketOperatorConsent::class)
        ->set('accept', true)
        ->call('confirm')
        ->assertRedirect(route('skatteverket.signIn', ['tillbaka' => '/moms', 'tjanst' => 'moms']));

    $company = $this->company->fresh();
    expect($company->operator_key)->toBe('grantpilot')
        ->and($company->operator_change_accepted_by)->toBe($this->owner->id)
        ->and($company->operator_change_accepted_at?->toDateString())->toBe('2027-02-10');

    $audit = AuditLog::query()->where('action', 'company.operator_change_accepted')->sole();
    expect($audit->payload)->toMatchArray(['from' => null, 'to' => 'grantpilot', 'via' => 'skatteverket', 'text_version' => Operator::ACCEPTANCE_TEXT_VERSION]);

    Mail::assertSent(OperatorChangeAcceptedMail::class, fn (OperatorChangeAcceptedMail $mail) => $mail->hasTo($this->owner->email)
        && $mail->operatorName === 'GrantPilot AB'
        && $mail->date === '10 februari 2027'
        && $mail->acceptedBy === $this->owner->name);

    // A second acceptance writes nothing.
    expect(DB::transaction(fn () => Operator::accept($company, $this->owner, 'skatteverket')))->toBeFalse()
        ->and(AuditLog::query()->where('action', 'company.operator_change_accepted')->count())->toBe(1);
});

it('lets only the owner or an admin accept', function () {
    $bookkeeper = Bookkeeping::member($this->company, 'bookkeeper');
    $this->actingAs($bookkeeper);

    $this->get(route('skatteverket.operator'))
        ->assertOk()
        ->assertSee('Ägaren eller en admin behöver godkänna bytet innan kopplingen kan slås på.')
        ->assertDontSee('Godkänn och slå på kopplingen');

    Livewire::test(SkatteverketOperatorConsent::class)
        ->set('accept', true)
        ->call('confirm')
        ->assertForbidden();

    expect($this->company->fresh()->operator_key)->toBeNull();
});

it('names the new operator on the public legal pages from all_from', function () {
    expect(LegalPageController::placeholders()['{foretag}'])->toBe('Nuvarande AB');

    $this->travelTo(opDay('2027-03-02 08:00'));

    expect(LegalPageController::placeholders()['{foretag}'])->toBe('GrantPilot AB')
        ->and(LegalPageController::placeholders()['{orgnr}'])->toBe('org.nr 559000-0002');
});
