@extends('layouts.auth')

@section('content')
    <div class="space-y-6">
        <div class="text-center">
            <h2 class="text-2xl font-black text-primary font-headline tracking-tight">Selamat Datang</h2>
            <p class="text-slate-500 text-sm font-body font-medium">Silakan masuk untuk melanjutkan akses ke sistem Zay
                Cell.</p>
        </div>

        @if($errors->any())
            <div
                class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-lg">error</span>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('status'))
            <div
                class="bg-blue-50 border border-blue-100 text-blue-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-lg">info</span>
                {{ session('status') }}
            </div>
        @endif

        @if(session('success'))
            <div
                class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-lg">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] uppercase font-black tracking-widest text-slate-400 ml-1">Nama Lengkap</label>
                <div class="relative">
                    <span
                        class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">person</span>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                        class="input-premium w-full pl-12 pr-4 py-4 rounded-2xl text-sm outline-none font-semibold"
                        placeholder="Masukkan Nama Lengkap Anda" required>
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center px-1">
                    <label class="text-[10px] uppercase font-black tracking-widest text-slate-400">Password</label>
                    <a href="{{ route('auth.forgot') }}"
                        class="text-[10px] uppercase font-black tracking-widest text-secondary hover:text-accent transition-colors font-bold">Lupa
                        Password?</a>
                </div>
                <div class="relative group/field">
                    <span
                        class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">lock</span>
                    <input type="password" name="password" id="pinInput"
                        class="input-premium w-full pl-12 pr-12 py-4 rounded-2xl text-sm outline-none font-semibold"
                        placeholder="Masukkan 6 Digit Terakhir NIK" maxlength="6" required>
                    <!-- Tombol Intip Password (Eye Icon) -->
                    <button type="button" onclick="togglePin('pinInput', 'pinIcon')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-secondary transition-colors focus:outline-none">
                        <span id="pinIcon" class="material-symbols-outlined text-lg">visibility_off</span>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-secondary to-accent text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-600/20 hover:scale-[1.02] active:scale-95 transition-all mt-4">
                Masuk Sekarang
            </button>
        </form>

        <div class="pt-6 border-t border-slate-100 text-center">
            <p class="text-slate-400 text-xs font-medium">Belum punya pengajuan? <a href="/#ajukan"
                    class="text-secondary font-black hover:underline">Gadai Sekarang</a></p>
        </div>
    </div>
@endsection