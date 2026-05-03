@extends('layouts.auth')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-black text-primary font-headline tracking-tight">Atur PIN Baru</h2>
        <p class="text-slate-500 text-sm font-body font-medium">Silakan buat PIN 6 digit yang baru untuk keamanan akun Anda.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined text-lg">error</span>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('auth.reset.post') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="nomor_wa" value="{{ $nomor_wa }}">

        <div class="space-y-2">
            <label class="text-[10px] uppercase font-black tracking-widest text-slate-400 ml-1">PIN Baru (6 Digit)</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">lock_open</span>
                <input type="password" name="password" id="pinInput"
                    class="input-premium w-full pl-12 pr-12 py-4 rounded-2xl text-sm outline-none font-semibold" 
                    placeholder="Masukkan PIN baru" maxlength="6" required autofocus>
                <!-- Tombol Intip PIN -->
                <button type="button" onclick="togglePin('pinInput', 'pinIcon')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-secondary transition-colors focus:outline-none">
                    <span id="pinIcon" class="material-symbols-outlined text-lg">visibility_off</span>
                </button>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-[10px] uppercase font-black tracking-widest text-slate-400 ml-1">Konfirmasi PIN Baru</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">verified_user</span>
                <input type="password" name="password_confirmation" id="pinConfirmInput"
                    class="input-premium w-full pl-12 pr-12 py-4 rounded-2xl text-sm outline-none font-semibold" 
                    placeholder="Ulangi PIN baru" maxlength="6" required>
                <!-- Tombol Intip Konfirmasi PIN -->
                <button type="button" onclick="togglePin('pinConfirmInput', 'pinConfirmIcon')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-secondary transition-colors focus:outline-none">
                    <span id="pinConfirmIcon" class="material-symbols-outlined text-lg">visibility_off</span>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-secondary to-accent text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-600/20 hover:scale-[1.02] active:scale-95 transition-all mt-4">
            Simpan PIN Baru
        </button>
    </form>
</div>
@endsection
