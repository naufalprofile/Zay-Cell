{{--
============================================================
PENGATURAN — Profil admin & info sistem
============================================================
Admin dapat mengubah nama, WA, dan password.
Info sistem: jumlah nasabah, jumlah transaksi.
--}}
@extends('layouts.admin')

@section('content')
    {{-- Container utama dirampingkan (p-8 menjadi p-4 md:p-6, space-y-8 ke space-y-6) --}}
    <div class="p-4 md:p-6 space-y-6 max-w-4xl mx-auto">

        {{-- Header --}}
        <header>
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Pengaturan</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola profil admin dan lihat statistik sistem.</p>
        </header>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div
                class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-3.5 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-base">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-600 p-3.5 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- Kolom Kiri: Profil + Statistik --}}
            <div class="space-y-4">
                {{-- Avatar Admin --}}
                <div class="bg-slate-900 rounded-xl p-5 text-center text-white shadow-md relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-blue-900"></div>
                    <div class="relative z-10">
                        {{-- Avatar diubah dari w-20 h-20 ke w-14 h-14 --}}
                        <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-xl font-black border-2 border-white/30">
                            {{ substr($pengguna->nama_lengkap, 0, 2) }}
                        </div>
                        <h3 class="text-base font-black">{{ $pengguna->nama_lengkap }}</h3>
                        <span class="text-[9px] font-bold text-blue-300 uppercase tracking-widest">Administrator</span>
                    </div>
                </div>

                {{-- Statistik Sistem: Padding dirampingkan (p-6 menjadi p-4, rounded-2rem menjadi rounded-xl) --}}
                <div class="bg-white rounded-xl p-4 border border-slate-100 shadow-sm space-y-3">
                    <h4 class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Info Sistem</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Total Nasabah</span>
                            <span class="text-xs font-black text-blue-600">{{ $totalNasabah }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Total Transaksi</span>
                            <span class="text-xs font-black text-blue-600">{{ $totalTransaksi }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Versi Aplikasi</span>
                            <span class="text-xs font-bold text-slate-900">v1.0.0</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Form Edit --}}
            <div class="lg:col-span-2">
                {{-- Form di-reduce: padding p-8 ke p-5, rounded-2rem ke rounded-xl, space-y-6 ke space-y-4 --}}
                <form action="{{ route('admin.pengaturan.update') }}" method="POST"
                    class="bg-white rounded-xl p-5 md:p-6 border border-slate-100 shadow-sm space-y-4">
                    @csrf

                    {{-- Data Pribadi --}}
                    <div>
                        <h3 class="text-xs font-black text-slate-900 mb-4 flex items-center gap-2 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-blue-600 text-sm">person</span>
                            Data Admin
                        </h3>
                        {{-- Gap grid input di-reduce --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                    value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Nomor WhatsApp</label>
                                <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $pengguna->nomor_wa) }}"
                                    required
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    {{-- Ganti Password --}}
                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-xs font-black text-slate-900 mb-1 flex items-center gap-2 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-blue-600 text-sm">lock</span>
                            Ganti Password
                        </h3>
                        <p class="text-[10px] text-slate-400 font-medium mb-3">Kosongkan jika tidak ingin mengubah.</p>
                        <div class="space-y-1.5">
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Password Baru (6 Digit)</label>
                            <input type="password" name="password_baru" maxlength="6"
                                placeholder="Masukkan 6 digit password baru"
                                class="w-full bg-slate-50 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500 md:max-w-xs">
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-md hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection