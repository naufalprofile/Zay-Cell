@extends('layouts.auth')

@section('content')
    <div class="space-y-6">
        <x-auth.header
            :title="($portal['isAdmin'] ?? false) ? 'Reset Password Admin' : 'Atur Password Baru'"
            subtitle="Silakan buat password baru minimal 6 karakter untuk keamanan akun Anda."
        />

        <x-auth.alert />

        <form action="{{ route($portal['resetPostRoute'] ?? 'auth.reset.post') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="nomor_wa" value="{{ $nomor_wa }}">

            <x-auth.input
                name="password"
                type="password"
                label="Password Baru (Min. 6 Karakter)"
                icon="bi-unlock"
                input-id="pinInput"
                placeholder="Masukkan password baru"
                minlength="6"
                autocomplete="new-password"
                :toggleable="true"
                required
                autofocus
            />

            <x-auth.input
                name="password_confirmation"
                type="password"
                label="Konfirmasi Password Baru"
                icon="bi-shield-check"
                input-id="pinConfirmInput"
                placeholder="Ulangi password baru"
                minlength="6"
                autocomplete="new-password"
                :toggleable="true"
                required
            />

            <x-auth.submit-button label="Simpan Password Baru" />
        </form>
    </div>
@endsection
