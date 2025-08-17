<x-mail::message>
# Customer Invoice Reminder.<br>
## Contract: {{ $reminder->name }}

Description<br>
{{ $reminder->description  }}<br><br>

This contract will expire in {{ $reminder->days }} days.

<x-mail::button :url="''">
View Contract Billing Details
</x-mail::button>

Regards,<br>
&copy; Kenac Computer Systems : {{ date('Y') }}
</x-mail::message>
