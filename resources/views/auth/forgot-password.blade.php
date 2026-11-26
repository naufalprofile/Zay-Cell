@extends('layouts.auth')

@section('content')
    <div class="space-y-6">
        <x-auth.header
            :title="($portal['isAdmin'] ?? false) ? 'Lupa Password Admin?' : 'Lupa Password?'"
            subtitle="Masukkan nomor WhatsApp Anda untuk menerima instruksi reset."
        />

        <x-auth.alert />

        <form action="{{ route($portal['forgotPostRoute'] ?? 'auth.forgot.post') }}" method="POST" class="space-y-5">
            @csrf

            <x-auth.input
                name="nomor_wa"
                type="tel"
                label="Nomor WhatsApp Terdaftar"
                icon="bi-telephone"
                input-id="forgotWaInput"
                placeholder="+62895xxxx"
                :value="old('nomor_wa')"
                oninput="normalisasiNomorWaInput(this)"
                required
                autofocus
            />

            <x-auth.submit-button label="Kirim Link Reset" />
        </form>

        <x-auth.footer-link
            link-text="Kembali ke Login"
            :href="route($portal['loginRoute'] ?? 'admin.login')"
            icon="bi-arrow-left"
        />
    </div>
@endsection
