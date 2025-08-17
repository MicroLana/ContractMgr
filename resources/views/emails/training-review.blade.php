<x-mail::message>
# {{ $reminder->name }}<br>

{{ $reminder->description }}<br>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
