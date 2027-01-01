<x-mail::message>
# {{ $companyName }}

{{ __('Företagets avtal om NONOX har förts över till :operator från och med :date. Godkänt av :user.', ['operator' => $operatorName, 'date' => $date, 'user' => $acceptedBy]) }}

{{ config('app.name') }}
</x-mail::message>
