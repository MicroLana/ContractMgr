<x-mail::message>
# {{ $reminder->title }}

{{ $reminder->description }} <br>

@component('mail::table')
    | Details          | Value                         |
    | ---------------- |:-----------------------------:|
    | Loan Type        | {{ $reminder->category }}      |
    | Amount           | {{ $reminder->amount }}        |
    | Payment Due Date | {{ $reminder->reminder_date }} |
@endcomponent

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
