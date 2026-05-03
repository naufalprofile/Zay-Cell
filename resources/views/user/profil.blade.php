{{--
============================================================
PROFIL & KEAMANAN — Halaman edit profil nasabah
============================================================
Nasabah dapat mengubah:
- Nama lengkap
- Nomor WhatsApp
- Password (PIN 6 digit)
--}}
@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-8 space-y-8 max-w-4xl mx-auto">

    {{-- Header Halaman --}}
    <header>
        <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Profil & Keamanan</h2>
        <p class="text-sm text-slate-500 font-medium">Kelola informasi akun dan keamanan login Anda.</p>
    </header>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-2xl text-sm font-bold flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-sm font-bold flex items-center gap-3">
            <span class="material-symbols-outlined">error</span>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Kolom Kiri: Info Akun (readonly) --}}
        <div class="space-y-6">
            {{-- Kartu Avatar --}}
            <div class="bg-blue-600 rounded-[2.5rem] p-8 text-center text-white shadow-xl relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl font-black border-4 border-white/30">
                        {{ substr($pengguna->nama_lengkap, 0, 2) }}
                    </div>
                    <h3 class="text-lg font-black">{{ $pengguna->nama_lengkap }}</h3>
                    <span class="text-[10px] font-bold text-blue-200 uppercase tracking-widest">Nasabah Terverifikasi</span>
                </div>
            </div>

            {{-- Info Akun --}}
            <div class="bg-white rounded-[2rem] p-6 border border-slate-50 shadow-sm space-y-4">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Informasi Akun</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-500 font-medium">Peran</span>
                        <span class="text-xs font-bold text-blue-600 uppercase">{{ $pengguna->peran }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-500 font-medium">Bergabung</span>
                        <span class="text-xs font-bold text-slate-900">{{ $pengguna->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-500 font-medium">Nomor WA</span>
                        <span class="text-xs font-bold text-slate-900">{{ $pengguna->nomor_wa }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Form Edit Profil --}}
        <div class="lg:col-span-2">
            <form action="{{ route('user.profil.update') }}" method="POST" class="bg-white rounded-[2.5rem] p-8 md:p-10 border border-slate-50 shadow-sm space-y-8">
                @csrf

                {{-- Section: Data Pribadi --}}
                <div>
                    <h3 class="text-sm font-black text-slate-900 mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">person</span>
                        Data Pribadi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Input Nama Lengkap --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required
                                   class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                        </div>

                        {{-- Input Nomor WA --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nomor WhatsApp</label>
                            <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $pengguna->nomor_wa) }}" required
                                   class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Section: Keamanan (Ganti Password) --}}
                <div class="border-t border-slate-100 pt-8">
                    <h3 class="text-sm font-black text-slate-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">lock</span>
                        Ganti Password
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mb-6">Kosongkan jika tidak ingin mengubah password.</p>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Password Baru (6 Digit)</label>
                        <input type="password" name="password_baru" maxlength="6" placeholder="Masukkan 6 digit password baru"
                               class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500 md:max-w-sm">
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
