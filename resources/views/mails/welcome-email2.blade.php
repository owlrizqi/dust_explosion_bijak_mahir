@component('mail::message')

# Hi, {{ $name }}

Your registration is rejected. Any inquiries you may email it to us

Thanks,<br>
{{ config('app.name') }}
@endcomponent
