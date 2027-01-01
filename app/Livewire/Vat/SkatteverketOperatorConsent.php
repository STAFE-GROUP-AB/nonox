<?php

declare(strict_types=1);

namespace App\Livewire\Vat;

use App\Http\Controllers\LegalPageController;
use App\Mail\OperatorChangeAcceptedMail;
use App\Models\Company;
use App\Models\User;
use App\Support\Legal\Operator;
use App\Support\Skatteverket\Skatteverket;
use App\Support\Toast;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Before the connection to Skatteverket can be turned on between the
 * change of operator's opt_in_from and all_from, the owner or an admin
 * accepts that the company's agreement moves to the new operator from today
 * (App\Support\Legal\Operator). The box is never ticked in advance and the
 * button is disabled until it is; both are checked again here. Once
 * accepted, the person goes on to sign in with Skatteverket, and the owner
 * gets a receipt by email.
 */
class SkatteverketOperatorConsent extends Component
{
    public bool $accept = false;

    #[Locked]
    public string $back = '';

    #[Locked]
    public string $service = '';

    public function mount(): void
    {
        abort_unless(Skatteverket::isAvailableTo($this->user()), 404);

        $this->back = (string) request()->query('tillbaka', '');
        $this->service = (string) request()->query('tjanst', '');

        if (! Operator::requiresOptIn($this->company())) {
            $this->redirect($this->signInUrl());
        }
    }

    public function confirm(): void
    {
        $company = $this->company();
        $user = $this->user();

        abort_unless($this->canAccept($user, $company), 403);

        if (! Operator::requiresOptIn($company)) {
            $this->redirect($this->signInUrl());

            return;
        }

        if (! $this->accept) {
            throw ValidationException::withMessages(['accept' => __('Kryssa i rutan för att godkänna bytet av avtalspart.')]);
        }

        $change = Operator::change();
        $accepted = DB::transaction(fn (): bool => Operator::accept($company, $user, 'skatteverket'));

        if ($accepted && $change !== null) {
            $operator = Operator::details($change['to']);
            $date = LegalPageController::longDate(CarbonImmutable::now(Operator::TIMEZONE)->toDateString());
            $receipt = __('Företagets avtal om NONOX har förts över till :operator från och med :date. Godkänt av :user.', [
                'operator' => $operator['name'],
                'date' => $date,
                'user' => $user->name,
            ]);

            $owner = $company->owner;

            if ($owner instanceof User) {
                Mail::to($owner->email)->send(new OperatorChangeAcceptedMail($company->name, $operator['name'], $date, $user->name));
            }

            Toast::flash($receipt);
        }

        $this->redirect($this->signInUrl());
    }

    public function render(): View
    {
        $change = Operator::change();
        $operator = Operator::details((string) ($change['to'] ?? ''));

        return view('livewire.vat.skatteverket-operator-consent', [
            'operator' => $operator,
            'canAccept' => $this->canAccept($this->user(), $this->company()),
        ]);
    }

    private function canAccept(User $user, Company $company): bool
    {
        return $user->hasTeamPermission($company, 'settings:manage');
    }

    private function signInUrl(): string
    {
        return route('skatteverket.signIn', array_filter(['tillbaka' => $this->back, 'tjanst' => $this->service], fn (string $value): bool => $value !== ''));
    }

    private function user(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    private function company(): Company
    {
        $company = $this->user()->currentCompany();
        abort_if($company === null, 404);

        return $company;
    }
}
