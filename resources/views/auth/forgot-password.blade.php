@extends('layouts.auth')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-black text-primary font-headline tracking-tight">Lupa PIN Anda?</h2>
        <p class="text-slate-500 text-sm font-body font-medium">Masukkan nomor WhatsApp Anda untuk menerima instruksi reset.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
            <span class="material-symbols-outlined text-lg">error</span>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('auth.forgot.post') }}" method="POST" class="space-y-5">
        @csrf
        <div class="space-y-2">
            {{-- 
                [KOMENTAR INDO] 
                Label input nomor WhatsApp terdaftar. Nomor harus dimasukkan menggunakan format +628...
            --}}
            <label class="text-[10px] uppercase font-black tracking-widest text-slate-400 ml-1">Nomor WhatsApp Terdaftar</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">call</span>
                {{-- 
                    [KOMENTAR INDO] 
                    Input nomor WhatsApp dengan placeholder diperbarui menggunakan contoh +62895xxxx sesuai permintaan.
                --}}
                <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" 
                    class="input-premium w-full pl-12 pr-4 py-4 rounded-2xl text-sm outline-none font-semibold" 
                    placeholder="+62895xxxx" required>
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-secondary to-accent text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-600/20 hover:scale-[1.02] active:scale-95 transition-all mt-4">
            Kirim Link Reset
        </button>
    </form>

    <div class="pt-6 border-t border-slate-100 text-center">
        <a href="{{ route('admin.login') }}" class="text-secondary text-xs font-black hover:text-accent flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali ke Login
        </a>
    </div>
</div>
@endsection
