@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header Form -->
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-bold text-slate-900 mb-3">Ajukan Gadai Anda</h1>
        <p class="text-slate-500">Isi detail barang Anda di bawah ini. Akun akan dibuat otomatis untuk Anda.</p>
    </div>

    <!-- Alert Error Laravel -->
    @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700 font-semibold">Ada kesalahan pada input Anda:</p>
                <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Form Utama -->
    <div class="glass p-8 md:p-10 rounded-3xl shadow-2xl">
        <form action="{{ route('gadai.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Informasi Personal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="nama_lengkap" placeholder="Contoh: Ahmad Zay" value="{{ old('nama_lengkap') }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp Aktif</label>
                    <input type="text" name="nomor_wa" placeholder="Contoh: +6289xxxx" value="{{ old('nomor_wa') }}" required
                        oninput="this.value = this.value.replace(/[^0-9+]/g, ''); if(this.value.startsWith('0')) this.value = '+62' + this.value.substring(1); if(this.value.startsWith('62')) this.value = '+' + this.value;"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Informasi Barang -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Barang & Kelengkapan</label>
                <textarea name="deskripsi" rows="3" placeholder="Contoh: iPhone 13 Pro 256GB, Mulus, Fullset, Baterai 90%" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Upload Foto -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2 italic">Foto KTP (Jelas & Terang)</label>
                    <div class="relative group cursor-pointer border-2 border-dashed border-slate-300 rounded-xl p-4 hover:border-blue-500 transition">
                        <input type="file" name="foto_ktp" required class="absolute inset-0 opacity-0 cursor-pointer">
                        <div class="text-center">
                            <svg class="mx-auto h-8 w-8 text-slate-400 group-hover:text-blue-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-xs text-slate-500 mt-2 block">Klik untuk pilih foto</span>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Barang Utama</label>
                    <div class="relative group cursor-pointer border-2 border-dashed border-slate-300 rounded-xl p-4 hover:border-blue-500 transition">
                        <input type="file" name="foto_barang_1" required class="absolute inset-0 opacity-0 cursor-pointer">
                        <div class="text-center">
                            <svg class="mx-auto h-8 w-8 text-slate-400 group-hover:text-blue-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <span class="text-xs text-slate-500 mt-2 block">Klik untuk pilih foto</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4">
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-4 rounded-xl shadow-xl hover:shadow-blue-200 transition-all hover:scale-[1.01] active:scale-[0.98]">
                    AJUKAN SEKARANG
                </button>
                <p class="text-center text-xs text-slate-400 mt-4">
                    Dengan klik tombol di atas, Anda menyetujui Ketentuan Layanan Zay Cell.
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
