@php
    use App\Http\Controllers\LegalPageController;
    use App\Support\Legal\Operator;

    $allFrom = LegalPageController::longDate((string) (Operator::change()['all_from'] ?? ''));
    $link = 'font-medium text-accent-600 underline';
@endphp

<x-ui.card :title="__('Kopplingen till Skatteverket drivs av :operator', ['operator' => $operator['name']])" data-testid="operator-consent">
    <p class="mt-2 max-w-3xl text-sm text-gray-600">{{ __(':operator (:org_number) har avtalet med Skatteverket och tar den :date över driften av NONOX, enligt mejlet till företagets ägare den 1 januari 2027. För att använda kopplingen redan nu behöver företagets avtal föras över till :operator från i dag. Tjänsten, priset, villkoren och personuppgiftsbiträdesavtalet är desamma; bara avtalsparten byts.', ['operator' => $operator['name'], 'org_number' => $operator['org_number'], 'date' => $allFrom]) }}</p>

    @if($canAccept)
        <form wire:submit="confirm" x-data="{ accepted: $wire.entangle('accept') }" class="mt-6 max-w-3xl">
            <label for="operator_accept" class="flex cursor-pointer items-start gap-3">
                {{-- Never ticked in advance; the border is darker than the default for contrast (Stella, 2027-01-01). --}}
                <input id="operator_accept" type="checkbox" x-model="accepted" class="mt-0.5 rounded-sm border-stone-500 text-accent-600 shadow-xs focus:ring-accent-500" data-testid="operator-accept">
                <span class="text-sm text-gray-700"><span class="font-semibold text-ink">{{ __('Jag godkänner avtalet med :operator', ['operator' => $operator['short_name']]) }}</span> {{ __('Jag godkänner att företagets avtal om NONOX och personuppgiftsbiträdesavtalet förs över till :operator (:org_number, :address) från i dag, i stället för från :date, och intygar att jag får företräda företaget.', ['operator' => $operator['name'], 'org_number' => $operator['org_number'], 'address' => $operator['address'], 'date' => $allFrom]) }}</span>
            </label>
            <p class="mt-1 ps-7 text-sm text-gray-600">
                <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener" class="{{ $link }}">{{ __('Villkor') }}</a>
                · <a href="{{ route('legal.dpa') }}" target="_blank" rel="noopener" class="{{ $link }}">{{ __('Personuppgiftsbiträdesavtal') }}</a>
                · <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener" class="{{ $link }}">{{ __('Integritetspolicy') }}</a>
                @if($operator['agreement_url'] !== '')
                    · <a href="{{ $operator['agreement_url'] }}" target="_blank" rel="noopener" class="{{ $link }}" data-testid="operator-agreement">{{ __('Läs :operators avtal', ['operator' => $operator['short_name']]) }} ↗</a>
                @endif
            </p>
            @error('accept')
                <p class="mt-2 ps-7 text-sm text-red-700">{{ $message }}</p>
            @enderror

            <div class="mt-6">
                <button type="submit" x-bind:disabled="! accepted" wire:loading.attr="disabled" x-bind:class="accepted ? 'bg-accent-600 text-white hover:bg-accent-700' : 'cursor-not-allowed bg-stone-200 text-stone-500'" class="inline-flex items-center rounded-lg bg-stone-200 px-4 py-2 text-sm font-semibold text-stone-500 max-sm:min-h-11" data-testid="operator-confirm">{{ __('Godkänn och slå på kopplingen') }}</button>
                {{-- The height is kept when the hint hides, so the page does not jump. --}}
                <p class="mt-2 min-h-5 text-xs text-gray-700"><span x-show="! accepted">{{ __('Knappen blir aktiv när du har godkänt avtalet.') }}</span></p>
            </div>
        </form>
    @else
        <p class="mt-6 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-950" data-testid="operator-needs-admin">{{ __('Ägaren eller en admin behöver godkänna bytet innan kopplingen kan slås på.') }}</p>
    @endif
</x-ui.card>
