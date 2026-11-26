@extends('layouts.auth')

@section('content')
    <div class="space-y-6">
        <x-auth.header
            :title="$portal['loginTitle'] ?? 'Selamat Datang'"
            :subtitle="$portal['loginSubtitle'] ?? 'Silakan masuk untuk melanjutkan akses ke sistem Zay Cell.'"
        />

        <x-auth.alert />

        <form action="{{ route($portal['loginPostRoute'] ?? 'admin.login.post') }}" method="POST" class="space-y-5">
            @csrf

            <x-auth.input
                name="nama_lengkap"
                label="Nama Lengkap"
                icon="bi-person"
                input-id="namaLengkapInput"
                placeholder="Masukkan Nama Lengkap Anda"
                :value="old('nama_lengkap')"
                autocomplete="name"
                required
                autofocus
            />

            <x-auth.input
                name="password"
                type="password"
                label="Password"
                icon="bi-lock"
                input-id="pinInput"
                placeholder="Masukkan Password Anda"
                autocomplete="current-password"
                :toggleable="true"
                required
            >
                <x-slot:labelRight>
                    <a href="{{ route($portal['forgotRoute'] ?? 'auth.forgot') }}"
                        class="text-[10px] uppercase font-black tracking-widest text-secondary hover:text-accent transition-colors font-bold">
                        Lupa Password?
                    </a>
                </x-slot:labelRight>
            </x-auth.input>

            <x-auth.submit-button label="Masuk Sekarang" />
        </form>

        <x-auth.footer-link
            text="Belum punya akun?"
            link-text="Daftar Sekarang"
            :href="route($portal['registerRoute'] ?? 'auth.register')"
        />
    </div>
@endsection
