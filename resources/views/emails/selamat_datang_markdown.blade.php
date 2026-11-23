@component('mail::message')
# Halo {{ $user->name }},

Terima kasih telah mendaftar di **{{ config('app.name') }}** menggunakan akun Google
({{ $user->email }}).

Mulai sekarang Anda dapat login cukup dengan menekan tombol **Login dengan Google**
tanpa perlu mengingat password.

@component('mail::button', ['url' => route('dashboard')])
Buka Dashboard
@endcomponent

Salam,
**Tim {{ config('app.name') }}**
@endcomponent
