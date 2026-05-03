{{--
============================================================
PENGATURAN — Profil admin & info sistem
============================================================
Admin dapat mengubah nama, WA, dan password.
Info sistem: jumlah nasabah, jumlah transaksi.
--}}
@extends('layouts.admin')

@section('content')
    <div class="p-4 md:p-8 space-y-8 max-w-4xl mx-auto">

        {{-- Header --}}
        <header>
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Pengaturan</h2>
            <p class="text-sm text-slate-500 font-medium">Kelola profil admin dan lihat statistik sistem.</p>
        </header>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div
                class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-2xl text-sm font-bold flex items-center gap-3">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-sm font-bold flex items-center gap-3">
                <span class="material-symbols-outlined">error</span>
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Kolom Kiri: Profil + Statistik --}}
            <div class="space-y-6">
                {{-- Avatar Admin --}}
                <div class="bg-slate-900 rounded-[2.5rem] p-8 text-center text-white shadow-xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-blue-900"></div>
                    <div class="relative z-10">
                        <div
                            class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl font-black border-4 border-white/30">
                            {{ substr($pengguna->nama_lengkap, 0, 2) }}
                        </div>
                        <h3 class="text-lg font-black">{{ $pengguna->nama_lengkap }}</h3>
                        <span class="text-[10px] font-bold text-blue-300 uppercase tracking-widest">Administrator</span>
                    </div>
                </div>

                {{-- Statistik Sistem --}}
                <div class="bg-white rounded-[2rem] p-6 border border-slate-50 shadow-sm space-y-4">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Info Sistem</h4>
                    <div class="space-y-3">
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
                <form action="{{ route('admin.pengaturan.update') }}" method="POST"
                    class="bg-white rounded-[2rem] p-6 md:p-8 border border-slate-50 shadow-sm space-y-6">
                    @csrf

                    {{-- Data Pribadi --}}
                    <div>
                        <h3 class="text-sm font-black text-slate-900 mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600">person</span>
                            Data Admin
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                    value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required
                                    class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nomor
                                    WhatsApp</label>
                                <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $pengguna->nomor_wa) }}"
                                    required
                                    class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    {{-- Ganti Password --}}
                    <div class="border-t border-slate-100 pt-8">
                        <h3 class="text-sm font-black text-slate-900 mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600">lock</span>
                            Ganti Password
                        </h3>
                        <p class="text-xs text-slate-400 font-medium mb-6">Kosongkan jika tidak ingin mengubah.</p>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Password Baru (6
                                Digit)</label>
                            <input type="password" name="password_baru" maxlength="6"
                                placeholder="Masukkan 6 digit password baru"
                                class="w-full bg-slate-50 rounded-2xl px-5 py-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500 md:max-w-sm">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection