{{-- 
============================================================
DASHBOARD UTAMA NASABAH
============================================================
Menampilkan ringkasan status gadai (pinjaman aktif, menunggu penaksiran, barang ditebus).
Ramping & ringkas.
--}}
@extends('layouts.nasabah')

@section('content')
    <div class="p-4 md:p-5 space-y-4 max-w-6xl mx-auto">

        {{-- Header dashboard --}}
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 bg-white/80 backdrop-blur-xl px-4 py-3.5 rounded-xl border border-slate-100 shadow-sm">
            <div>
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Halo, {{ Auth::user()->nama_lengkap }}!</h2>
                <p class="text-xs text-slate-500 font-medium">Selamat datang kembali di portal Zay Cell. Aset Anda ada di tangan yang aman.</p>
            </div>
            <div class="flex items-center gap-2.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white font-black text-[11px]">
                    {{ substr(Auth::user()->nama_lengkap, 0, 2) }}
                </div>
                <div>
                    <p class="text-xs font-black text-slate-900 uppercase tracking-tight line-clamp-1">
                        {{ Auth::user()->nama_lengkap }}
                    </p>
                    <span class="text-[9px] text-blue-600 font-bold uppercase tracking-widest block leading-none">Nasabah Terverifikasi</span>
                </div>
            </div>
        </header>

        {{-- Ringkasan Bento Cards --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-3.5">

            {{-- Card Pinjaman Aktif --}}
            <div class="bg-white p-4 rounded-xl shadow-sm group relative overflow-hidden border border-slate-100">
                <div class="absolute -right-3 -top-3 text-blue-50 opacity-20">
                    <i class="bi bi-cash-stack text-6xl"></i>
                </div>
                <div class="relative z-10">
                    <span class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mb-1.5 block">Pinjaman Aktif</span>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">
                            Rp {{ number_format($daftarGadai->where('status', 'aktif')->sum('nominal_pinjaman'), 0, ',', '.') }}
                        </h3>
                        <span class="text-[10px] font-bold text-slate-400">/ {{ $daftarGadai->where('status', 'aktif')->count() }} Barang</span>
                    </div>
                    <div class="mt-2.5 text-[9px] font-bold text-slate-400 bg-slate-50 w-fit px-2.5 py-0.5 rounded-full uppercase tracking-widest">
                        Update hari ini
                    </div>
                </div>
            </div>

            {{-- Card Menunggu Penaksiran --}}
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                <span class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mb-1.5 block">Menunggu Penaksiran</span>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">
                        {{ $daftarGadai->where('status', 'menunggu')->count() }}
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400">Barang</span>
                </div>
                <div class="mt-2.5 flex -space-x-2">
                    @foreach($daftarGadai->where('status', 'menunggu')->take(3) as $item)
                        <div class="w-6 h-6 rounded-full bg-slate-100 border-2 border-white overflow-hidden shadow-sm">
                            <img src="{{ asset('storage/' . $item->foto_barang_1) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                        </div>
                    @endforeach
                    @if($daftarGadai->where('status', 'menunggu')->count() > 3)
                        <div class="w-6 h-6 rounded-full bg-blue-600 border-2 border-white flex items-center justify-center">
                            <span class="text-[9px] font-bold text-white">+{{ $daftarGadai->where('status', 'menunggu')->count() - 3 }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card Barang Ditebus --}}
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 p-4 rounded-xl shadow-sm text-white">
                <span class="text-[9px] font-bold text-white/70 uppercase tracking-widest mb-1.5 block">Barang Ditebus</span>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-black text-white tracking-tight">
                        {{ $daftarGadai->where('status', 'lunas')->count() }}
                    </h3>
                    <span class="text-[10px] font-bold text-white/60">Total Selamanya</span>
                </div>
                <a href="{{ route('user.gadai.buat') }}" class="mt-3 text-[10px] font-bold text-white inline-flex items-center gap-1.5 hover:gap-2.5 transition-all uppercase tracking-wider">
                    Gadai Barang Lagi <i class="bi bi-arrow-right text-xs"></i>
                </a>
            </div>
        </section>

        {{-- Tabel pengajuan terbaru + sidebar bantuan --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

            {{-- List Pengajuan Terbaru --}}
            <div class="lg:col-span-8 bg-white rounded-xl p-4 shadow-sm border border-slate-100">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-base font-black text-slate-900 tracking-tight">Pengajuan Terbaru</h3>
                    <span class="text-[9px] bg-slate-50 px-2.5 py-0.5 rounded-full font-bold text-slate-400 uppercase tracking-widest">Real-time Data</span>
                </div>

                @php
                    $pengajuanTerbaru = $daftarGadai->where('status', '!=', 'lunas');
                @endphp

                @if($pengajuanTerbaru->isEmpty())
                    <div class="py-5 text-center space-y-1.5">
                        <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
                            <i class="bi bi-box-seam text-slate-300 text-xl"></i>
                        </div>
                        <p class="text-slate-400 text-xs font-medium">Belum ada riwayat pengajuan gadai.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[9px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                    <th class="pb-2.5 px-2">Detail Barang</th>
                                    <th class="pb-2.5 px-2">Status</th>
                                    <th class="pb-2.5 px-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($pengajuanTerbaru as $gadai)
                                    <tr class="gadai-row group hover:bg-slate-50/50 transition-all" data-search="{{ $gadai->deskripsi_barang }} {{ $gadai->kode_booking }} {{ $gadai->status }}">
                                        <td class="py-2.5 px-2">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-9 h-9 bg-slate-100 rounded-lg flex items-center justify-center overflow-hidden shrink-0">
                                                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-black text-slate-900 truncate max-w-[160px]">{{ $gadai->deskripsi_barang }}</p>
                                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">#{{ $gadai->kode_booking }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2">
                                            @php
                                                $statusConfig = [
                                                    'menunggu' => ['label' => 'PENDING', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                                    'aktif' => ['label' => 'DIGADAI', 'color' => 'bg-blue-50 text-blue-600 border-blue-100'],
                                                    'lunas' => ['label' => 'LUNAS', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                                    'terlelang' => ['label' => 'TERLELANG', 'color' => 'bg-red-50 text-red-600 border-red-100'],
                                                ][$gadai->status] ?? ['label' => strtoupper($gadai->status), 'color' => 'bg-slate-50 text-slate-600 border-slate-100'];
                                            @endphp
                                            <span class="{{ $statusConfig['color'] }} px-2 py-0.5 rounded-full text-[8px] font-black uppercase border tracking-widest">
                                                {{ $statusConfig['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-2 text-right">
                                            <a href="{{ route('user.detail', $gadai->id) }}" class="inline-flex items-center justify-center w-7 h-7 bg-slate-900 text-white rounded-lg hover:bg-blue-600 transition">
                                                <i class="bi bi-eye text-xs"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Sidebar: Bantuan & Live Chat --}}
            <div class="lg:col-span-4 space-y-3.5">
                <div class="bg-slate-900 text-white p-4 rounded-xl shadow-sm relative overflow-hidden">
                    <div class="absolute bottom-0 right-0 opacity-10 translate-x-1/4 translate-y-1/4">
                        <i class="bi bi-patch-check-fill text-6xl"></i>
                    </div>
                    <h4 class="text-sm font-black mb-1 tracking-tight">Purna Jual Aman</h4>
                    <p class="text-[11px] text-slate-400 mb-2.5 leading-relaxed">Barang jaminan Anda diasuransikan sepenuhnya selama masa gadai berlangsung.</p>
                    <div class="flex items-center gap-1.5 text-[9px] font-black text-blue-400 tracking-wider">
                        <i class="bi bi-shield-check text-xs"></i>
                        TERPROTEKSI 100%
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                    <div class="flex flex-col items-center text-center space-y-2.5">
                        <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center">
                            <i class="bi bi-chat-left-text text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-sm tracking-tight">Butuh Bantuan?</h4>
                            <p class="text-[8px] text-slate-400 font-bold uppercase tracking-widest">Layanan Live Chat 24/7</p>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">Punya pertanyaan seputar taksiran harga? Hubungi Admin kami sekarang.</p>

                        <a href="{{ route('user.chat') }}" class="w-full text-center bg-slate-900 text-white py-2.5 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 transition-all block">
                            Mulai Chat Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('globalSearchInput');
            const rows = document.querySelectorAll('.gadai-row');

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const query = e.target.value.toLowerCase();
                    rows.forEach(row => {
                        const text = row.getAttribute('data-search').toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endsection
