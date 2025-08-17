<x-mail::message>
# Dear User

This serves to notify that a contract has been created by {{ auth()->user()->firstname . ' ' . auth()->user()->lastname }}.<br>

<x-mail::button :url="''">
View Contract Details
</x-mail::button>

Regards,<br>
Kenac Computer Systems - Contracts
</x-mail::message>
