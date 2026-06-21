{{-- Menggunakan layout nasabah (UI identik admin, sidebar berbeda) --}}
@extends('layouts.nasabah')

@section('content')
    <!-- Container Utama Dashboard Premium faham!!!!! -->
    <div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto">

        <!-- Top Bar: Selamat Datang & Profil faham!!!!! -->
        <header
            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white/50 backdrop-blur-xl p-6 rounded-[2rem] border border-white shadow-sm">
            <div class="flex flex-col">
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Halo, {{ Auth::user()->nama_lengkap }}!</h2>
                <p class="text-sm text-slate-500 font-medium">Selamat datang kembali di portal Zay Cell. Aset Anda ada di
                    tangan yang aman. faham!!!!!</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-50">
                <div
                    class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black text-xs">
                    {{ substr(Auth::user()->nama_lengkap, 0, 2) }}
                </div>
                <div class="pr-2">
                    <p class="text-xs font-black text-slate-900 uppercase tracking-tighter line-clamp-1">
                        {{ Auth::user()->nama_lengkap }}
                    </p>
                    <span class="text-[10px] text-blue-600 font-bold uppercase tracking-widest">Nasabah Terverifikasi</span>
                </div>
            </div>
        </header>

        <!-- Ringkasan Bento (Bento Cards) faham!!!!! -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Pinjaman Aktif Card faham!!!!! -->
            <div
                class="bg-white p-8 rounded-[2.5rem] shadow-[0_20px_40px_rgba(9,20,38,0.05)] group relative overflow-hidden border border-slate-50">
                <div
                    class="absolute -right-4 -top-4 text-blue-50 opacity-10 transition-transform duration-500 group-hover:scale-125">
                    <span class="material-symbols-outlined text-9xl">payments</span>
                </div>
                <div class="relative z-10">
                    <span class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-4 block">Pinjaman
                        Aktif</span>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter">
                            Rp
                            {{ number_format($daftarGadai->where('status', 'aktif')->sum('nominal_pinjaman'), 0, ',', '.') }}
                        </h3>
                        <span class="text-xs font-bold text-slate-400">/
                            {{ $daftarGadai->where('status', 'aktif')->count() }} Barang</span>
                    </div>
                    <div
                        class="mt-6 flex items-center text-[10px] font-bold text-slate-400 bg-slate-50 w-fit px-3 py-1.5 rounded-full uppercase tracking-widest">
                        Update hari ini
                    </div>
                </div>
            </div>

            <!-- Menunggu Penaksiran Card faham!!!!! -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-[0_20px_40px_rgba(9,20,38,0.05)] group border border-slate-50">
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-4 block">Menunggu
                    Penaksiran</span>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">
                        {{ $daftarGadai->where('status', 'menunggu')->count() }}
                    </h3>
                    <span class="text-xs font-bold text-slate-400">Barang</span>
                </div>
                <div class="mt-6 flex -space-x-2">
                    @foreach($daftarGadai->where('status', 'menunggu')->take(3) as $item)
                        <div class="w-8 h-8 rounded-full bg-slate-100 border-2 border-white overflow-hidden shadow-sm">
                            <img src="{{ asset('storage/' . $item->foto_barang_1) }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                    @if($daftarGadai->where('status', 'menunggu')->count() > 3)
                        <div class="w-8 h-8 rounded-full bg-blue-600 border-2 border-white flex items-center justify-center">
                            <span
                                class="text-[10px] font-bold text-white">+{{ $daftarGadai->where('status', 'menunggu')->count() - 3 }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Total Selesai Card (CTA) faham!!!!! -->
            <div class="bg-blue-600 p-8 rounded-[2.5rem] shadow-xl relative overflow-hidden text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
                <div class="relative z-10">
                    <span
                        class="text-[10px] font-bold text-white/70 uppercase tracking-[0.2em] mb-4 block text-white/60">Barang
                        Ditebus</span>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-4xl font-black text-white tracking-tighter">
                            {{ $daftarGadai->where('status', 'lunas')->count() }}
                        </h3>
                        <span class="text-xs font-bold text-white/50">Total Selamanya</span>
                    </div>
                    <a href="{{ route('user.gadai.buat') }}"
                        class="mt-6 text-xs font-bold text-white flex items-center gap-1 hover:gap-3 transition-all">
                        Gadai Barang Lagi <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Table Section & Info Sidebar faham!!!!! -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- List Pengajuan Terbaru faham!!!!! -->
            <div
                class="lg:col-span-8 bg-white rounded-[2.5rem] p-8 md:p-10 shadow-[0_20px_40px_rgba(9,20,38,0.05)] border border-slate-50">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Pengajuan Terbaru</h3>
                    <span
                        class="text-[10px] bg-slate-50 px-3 py-1 rounded-full font-bold text-slate-400 uppercase tracking-widest">Real-time
                        Data</span>
                </div>

                @php
                    // [KOMENTAR INDO] Filter data agar barang dengan status 'lunas' tidak ditampilkan di pengajuan terbaru
                    $pengajuanTerbaru = $daftarGadai->where('status', '!=', 'lunas');
                @endphp

                @if($pengajuanTerbaru->isEmpty())
                    <div class="py-12 text-center space-y-4">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
                            <span class="material-symbols-outlined text-slate-200 text-4xl">inventory_2</span>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Belum ada riwayat pengajuan gadai. faham!!!!!</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                                    <th class="pb-6 px-4">Detail Barang</th>
                                    <th class="pb-6 px-4">Status</th>
                                    <th class="pb-6 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($pengajuanTerbaru as $gadai)
                                    {{-- [KOMENTAR INDO] Tambahkan class 'gadai-row' dan 'data-search' untuk fitur pencarian JS --}}
                                    <tr class="gadai-row group hover:bg-slate-50/50 transition-all" data-search="{{ $gadai->deskripsi_barang }} {{ $gadai->kode_booking }} {{ $gadai->status }}">
                                        <td class="py-6 px-4">
                                            <div class="flex items-center gap-4">
                                                <div
                                                    class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center overflow-hidden shadow-sm">
                                                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}"
                                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                </div>
                                                <div>
                                                    <p class="text-sm font-black text-slate-900 truncate max-w-[150px]">
                                                        {{ $gadai->deskripsi_barang }}
                                                    </p>
                                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                                                        #{{ $gadai->kode_booking }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-6 px-4">
                                            @php
                                                $statusConfig = [
                                                    'menunggu' => ['label' => 'PENDING', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                                    'aktif' => ['label' => 'DIGADAI', 'color' => 'bg-blue-50 text-blue-600 border-blue-100'],
                                                    'lunas' => ['label' => 'LUNAS', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                                    'terlelang' => ['label' => 'TERLELANG', 'color' => 'bg-red-50 text-red-600 border-red-100'],
                                                ][$gadai->status] ?? ['label' => strtoupper($gadai->status), 'color' => 'bg-slate-50 text-slate-600 border-slate-100'];
                                            @endphp
                                            <span
                                                class="{{ $statusConfig['color'] }} px-3 py-1.5 rounded-full text-[9px] font-black uppercase border tracking-widest">
                                                {{ $statusConfig['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-6 px-4 text-right">
                                            <a href="{{ route('user.detail', $gadai->id) }}"
                                                class="inline-flex items-center justify-center w-10 h-10 bg-slate-900 text-white rounded-xl hover:bg-blue-600 transition shadow-lg shadow-slate-100 group-hover:-translate-y-1">
                                                <span class="material-symbols-outlined text-sm">visibility</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Sidebar: Bantuan & Live Chat faham!!!!! -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Info Card faham!!!!! -->
                <div class="bg-slate-900 text-white p-10 rounded-[2.5rem] shadow-xl relative overflow-hidden">
                    <div class="absolute bottom-0 right-0 opacity-10 translate-x-1/4 translate-y-1/4">
                        <span class="material-symbols-outlined text-[10rem]">verified</span>
                    </div>
                    <h4 class="text-xl font-black mb-4 tracking-tighter">Purna Jual Aman</h4>
                    <p class="text-sm text-slate-400 mb-8 leading-relaxed font-medium">Barang jaminan Anda diasuransikan
                        sepenuhnya selama masa gadai berlangsung. faham!!!!!</p>
                    <div class="flex items-center gap-2 text-xs font-black text-blue-400">
                        <span class="material-symbols-outlined text-sm">security</span>
                        TERPROTEKSI 100%
                    </div>
                </div>

                <!-- UI Live Chat (Hanya UI) faham!!!!! -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-50 shadow-[0_20px_40px_rgba(9,20,38,0.05)]">
                    <div class="flex flex-col items-center text-center space-y-4">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600 text-3xl font-light">forum</span>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-black text-slate-900 tracking-tight">Butuh Bantuan?</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Layanan Live Chat 24/7
                            </p>
                        </div>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed">Punya pertanyaan seputar taksiran
                            harga? Hubungi Admin kami sekarang.</p>

                        <!-- Simuasi Chat UI (Hanya Desain) faham!!!!! -->
                        <div class="w-full space-y-3 pt-4">
                            <div class="flex justify-end">
                                <div
                                    class="bg-blue-600 text-white p-3 rounded-2xl rounded-tr-none text-[10px] font-bold max-w-[80%] text-left">
                                    Halo Admin, mau tanya status barang saya...
                                </div>
                            </div>
                            <div class="flex justify-start">
                                <div
                                    class="bg-slate-100 text-slate-600 p-3 rounded-2xl rounded-tl-none text-[10px] font-bold max-w-[80%] text-left">
                                    Baik Pak Alex, tim kami sedang melakukan penaksiran.
                                </div>
                            </div>
                        </div>

                        <button
                            class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg shadow-slate-100 active:scale-95">
                            Mulai Chat Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- [KOMENTAR INDO] Script Vanilla JS untuk pencarian instan (real-time) di list Pengajuan Terbaru --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil elemen input pencarian dari header layout nasabah
            const searchInput = document.getElementById('globalSearchInput');
            // Ambil semua baris tabel yang memiliki class gadai-row
            const rows = document.querySelectorAll('.gadai-row');

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const query = e.target.value.toLowerCase();
                    
                    rows.forEach(row => {
                        // Ambil semua teks target pencarian dari atribut data-search
                        const text = row.getAttribute('data-search').toLowerCase();
                        
                        // Cek kecocokan teks
                        if (text.includes(query)) {
                            row.style.display = ''; // Munculkan
                        } else {
                            row.style.display = 'none'; // Sembunyikan
                        }
                    });
                });
            }
        });
    </script>
@endsection