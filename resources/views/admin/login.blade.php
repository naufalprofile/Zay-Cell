@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto pt-12 pb-20">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Login Admin</h1>
        <p class="text-slate-500 text-sm">Masuk untuk mengelola pengajuan gadai Zay Cell.</p>
    </div>

    @if($errors->has('error'))
    <div class="bg-red-50 text-red-600 p-4 rounded-xl border border-red-100 mb-6 text-sm font-medium">
        {{ $errors->first('error') }}
    </div>
    @endif

    <div class="glass p-8 rounded-3xl shadow-xl">
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Username (Nomor WA)</label>
                <input type="text" name="nomor_wa" required placeholder="admin_zay"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition uppercase">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">PIN Keamanan (6 Digit)</label>
                <input type="password" name="password" required placeholder="******" maxlength="6"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
            </div>
            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-xl hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                MASUK KE DASHBOARD
            </button>
        </form>
    </div>
    
    <div class="text-center mt-8">
        <a href="/" class="text-sm text-slate-400 hover:text-blue-600 transition">&larr; Kembali ke Beranda</a>
    </div>
</div>
@endsection
