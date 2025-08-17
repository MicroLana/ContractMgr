<x-mail::message>
    @if($reminder->days > 1)
        # You have a contract that is expiring soon.<br>
    @else
        # Your contract has expired.<br>
    @endif
    ## Contract: {{ $reminder->name }}

    Description<br>
    {{ $reminder->description  }}<br><br>

    @if($reminder->days > 1)
        This contract will expire in {{ $reminder->days }} days.
    @endif

<x-mail::button :url="'https:localhost:8000/{{ $reminder->url }}'">
    View Contract Information
</x-mail::button>

    Regards,<br>
    &copy; Kenac Computer Systems : {{ date('Y') }}
</x-mail::message>
