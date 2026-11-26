@extends('layouts.auth')

@section('content')
    <div class="space-y-6">
        <x-auth.header
            :title="$portal['registerTitle'] ?? 'Daftar Akun Nasabah'"
            :subtitle="$portal['registerSubtitle'] ?? 'Buat akun nasabah Zay Cell untuk mengajukan dan memantau gadai.'"
        />

        <x-auth.alert />

        <form action="{{ route($portal['registerPostRoute'] ?? 'auth.register.post') }}" method="POST" class="space-y-4">
            @csrf

            <x-auth.input
                name="nama_lengkap"
                label="Nama Lengkap"
                icon="bi-person"
                input-id="registerNama"
                placeholder="Masukkan Nama Lengkap Anda"
                :value="old('nama_lengkap')"
                autocomplete="name"
                required
                autofocus
            />

            <x-auth.input
                name="nomor_wa"
                type="tel"
                label="Nomor WhatsApp"
                icon="bi-telephone"
                input-id="registerWa"
                placeholder="+62895xxxx"
                :value="old('nomor_wa')"
                autocomplete="tel"
                oninput="normalisasiNomorWaInput(this)"
                required
            />

            <x-auth.input
                name="password"
                type="password"
                label="Password"
                icon="bi-lock"
                input-id="registerPassword"
                placeholder="Minimal 6 karakter"
                minlength="6"
                autocomplete="new-password"
                :toggleable="true"
                required
            />

            <x-auth.input
                name="password_confirmation"
                type="password"
                label="Konfirmasi Password"
                icon="bi-shield-check"
                input-id="registerPasswordConfirm"
                placeholder="Ulangi password Anda"
                minlength="6"
                autocomplete="new-password"
                :toggleable="true"
                required
            />

            <x-auth.submit-button label="Daftar Sekarang" />
        </form>

        <x-auth.footer-link
            text="Sudah punya akun?"
            link-text="Masuk Sekarang"
            :href="route($portal['loginRoute'] ?? 'admin.login')"
        />
    </div>
@endsection
