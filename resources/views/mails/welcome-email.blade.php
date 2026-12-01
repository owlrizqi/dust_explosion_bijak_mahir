@component('mail::message')

# Hi, {{ $name }}

Your account has been created successfully. Here are your login details:

**Email:** {{ $email }}

**Password:** {{ $password }}

Please change your password after logging in for the first time.

@component('mail::button', ['url' => 'http://127.0.0.1:8000/profile'])
Click here to login
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
