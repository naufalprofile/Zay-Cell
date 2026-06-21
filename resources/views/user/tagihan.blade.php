{{--
============================================================
TAGIHAN & JATUH TEMPO — Pinjaman aktif nasabah
============================================================
Menampilkan daftar pinjaman yang sedang berjalan (status=aktif)
dengan indikator warna jatuh tempo:
- Biru: Masih aman (>2 hari)
- Kuning: Mendekati jatuh tempo (≤2 hari)
- Merah: Sudah lewat jatuh tempo
--}}
@extends('layouts.nasabah')

@section('content')
    <div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto">

        {{-- Header Halaman --}}
        <header class="mb-6">
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Tagihan & Jatuh Tempo</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Pantau deadline penebusan barang Anda agar tidak terlewat.
            </p>
        </header>

        {{-- Form Pencarian & Filter Tanggal --}}
        <form action="{{ route('user.tagihan') }}" method="GET"
            class="flex flex-wrap md:flex-nowrap items-center gap-3 w-full mb-8">
            {{-- Input Search --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <span class="material-symbols-outlined text-slate-400 text-[20px]">search</span>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full bg-white border border-slate-100 text-slate-900 text-[13px] font-semibold rounded-full focus:ring-4 focus:ring-blue-100 focus:border-blue-500 block pl-11 py-2.5 transition shadow-sm"
                    placeholder="Cari nasabah atau barang...">
            </div>

            {{-- Input Date --}}
            <div class="relative w-full md:w-48">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="w-full bg-white border border-slate-100 text-slate-900 text-[13px] font-semibold rounded-full focus:ring-4 focus:ring-blue-100 focus:border-blue-500 block px-4 py-2.5 transition shadow-sm">
            </div>

            {{-- Tombol Cari --}}
            <button type="submit"
                class="w-full md:w-auto px-6 py-2.5 bg-blue-600 text-white font-bold text-[13px] rounded-full hover:bg-blue-700 transition shadow-sm">
                Cari
            </button>
        </form>

    @if($daftarTagihan->isEmpty())
        {{-- State kosong: tidak ada tagihan aktif --}}
        <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-50 shadow-sm">
            <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-emerald-400 text-4xl">check_circle</span>
            </div>
            <h3 class="text-lg font-black text-slate-900 mb-2">Tidak Ada Tagihan</h3>
            <p class="text-sm text-slate-400 font-medium">Anda tidak memiliki pinjaman aktif saat ini. Semua aman!</p>
        </div>
    @else
        {{-- Daftar Kartu Tagihan --}}
        <div class="space-y-6">
            @foreach($daftarTagihan as $tagihan)
                @php
                    // Hitung sisa hari menuju jatuh tempo (Dibulatkan agar tidak muncul desimal)
                    $sisaHari = round(now()->floatDiffInDays($tagihan->tanggal_jatuh_tempo, false));

                    // Tentukan warna berdasarkan sisa hari
                    if ($sisaHari < 0) {
                        // MERAH: Sudah lewat jatuh tempo (wanprestasi)
                        $warnaCard = 'border-red-200 bg-red-50/30';
                        $warnaBadge = 'bg-red-100 text-red-700';
                        $warnaProgress = 'bg-red-500';
                        $labelStatus = 'LEWAT ' . abs($sisaHari) . ' HARI';
                        $iconStatus = 'warning';
                    } elseif ($sisaHari <= 2) {
                        // KUNING: Mendekati jatuh tempo (≤2 hari)
                        $warnaCard = 'border-amber-200 bg-amber-50/30';
                        $warnaBadge = 'bg-amber-100 text-amber-700 animate-pulse';
                        $warnaProgress = 'bg-amber-500';
                        $labelStatus = 'SISA ' . $sisaHari . ' HARI';
                        $iconStatus = 'schedule';
                    } else {
                        // BIRU: Masih aman (>2 hari)
                        $warnaCard = 'border-blue-100 bg-white';
                        $warnaBadge = 'bg-blue-100 text-blue-700';
                        $warnaProgress = 'bg-blue-500';
                        $labelStatus = 'SISA ' . $sisaHari . ' HARI';
                        $iconStatus = 'verified';
                    }

                    // Hitung total yang harus ditebus (pinjaman + bunga)
                    $totalTebus = $tagihan->nominal_pinjaman + ($tagihan->nominal_pinjaman * ($tagihan->persentase_bunga ?? 0) / 100);

                    // Hitung persentase progress bar (max 30 hari sebagai basis)
                    $totalTenor = max(1, now()->diffInDays($tagihan->created_at));
                    $progressPersen = min(100, max(0, (1 - ($sisaHari / max(1, $totalTenor))) * 100));
                @endphp

                <div class="rounded-3xl border {{ $warnaCard }} shadow-sm overflow-hidden p-5 md:p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center gap-6 w-full">

                        {{-- Foto & Deskripsi Barang --}}
                        <div class="flex items-center gap-4 w-full lg:w-48 flex-shrink-0">
                            <div class="w-14 h-14 rounded-[1rem] overflow-hidden bg-slate-100 shadow-sm flex-shrink-0">
                                <img src="{{ asset('storage/' . $tagihan->foto_barang_1) }}"
                                     class="w-full h-full object-cover" alt="Barang gadai">
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-black text-slate-900 truncate">{{ $tagihan->deskripsi_barang }}</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5 truncate">#{{ $tagihan->kode_booking }}</p>
                            </div>
                        </div>

                        {{-- Info Finansial --}}
                        <div class="flex items-center justify-between lg:justify-center gap-2 md:gap-4 flex-1 min-w-0 overflow-x-auto pb-2 lg:pb-0 hide-scrollbar">
                            <div class="px-2 py-2 text-center border border-slate-50/50 rounded-2xl flex-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Pinjaman</p>
                                <p class="text-[11px] md:text-[12px] font-black text-slate-900 whitespace-nowrap">Rp {{ number_format($tagihan->nominal_pinjaman, 0, ',', '.') }}</p>
                            </div>
                            <div class="px-2 py-2 text-center border border-slate-50/50 rounded-2xl flex-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Bunga</p>
                                <p class="text-[11px] md:text-[12px] font-black text-slate-900 whitespace-nowrap">{{ $tagihan->persentase_bunga ?? 0 }}%</p>
                            </div>
                            <div class="px-2 py-2 text-center border border-slate-50/50 rounded-2xl flex-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Tebus</p>
                                <p class="text-[11px] md:text-[12px] font-black text-blue-600 whitespace-nowrap">Rp {{ number_format($totalTebus, 0, ',', '.') }}</p>
                            </div>
                            <div class="px-2 py-2 text-center border border-slate-50/50 rounded-2xl flex-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Jatuh Tempo</p>
                                <p class="text-[11px] md:text-[12px] font-black text-slate-900 mt-1 whitespace-nowrap">{{ $tagihan->tanggal_jatuh_tempo->format('d M Y') }}</p>
                            </div>
                        </div>

                        {{-- Badge Status Warna & Aksi --}}
                        <div class="flex items-center justify-end gap-3 flex-shrink-0 relative">
                            <span class="{{ $warnaBadge }} px-4 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest flex items-center gap-1.5 shadow-sm">
                                <span class="material-symbols-outlined text-[14px]">{{ $iconStatus }}</span>
                                {{ $labelStatus }}
                            </span>

                            {{-- Tombol Titik Tiga & Dropdown --}}
                            <div class="dropdown-container relative">
                                <button type="button" onclick="toggleDropdown('dropdown-{{ $tagihan->id }}')" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-50 transition focus:outline-none flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">more_vert</span>
                                </button>

                                {{-- Dropdown Menu --}}
                                <div id="dropdown-{{ $tagihan->id }}" class="dropdown-menu hidden absolute right-0 top-10 w-40 bg-white rounded-2xl shadow-xl border border-slate-100 z-10 overflow-hidden origin-top-right">
                                    <a href="{{ route('user.tagihan.pdf', $tagihan->id) }}" target="_blank" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                        <span class="material-symbols-outlined text-[18px] text-slate-400">picture_as_pdf</span>
                                        Cetak PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Progress Bar Visual --}}
                    <div class="mt-5">
                        <div class="w-full h-[6px] bg-slate-100 rounded-full overflow-hidden">
                            <div class="{{ $warnaProgress }} h-full rounded-full transition-all duration-700 shadow-sm" style="width: {{ $progressPersen }}%"></div>
                        </div>
                        <div class="flex justify-between mt-2.5 text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                            <span>Tanggal Pinjam: {{ $tagihan->created_at->format('d M Y') }}</span>
                            <span>Deadline: {{ $tagihan->tanggal_jatuh_tempo->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Script Dropdown Menu --}}
<script>
    function toggleDropdown(id) {
        // Tutup dropdown lain yang sedang terbuka
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu.id !== id) menu.classList.add('hidden');
        });
        // Toggle dropdown yang diklik
        document.getElementById(id).classList.toggle('hidden');
    }

    // Tutup dropdown jika klik di luar area dropdown
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-container')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });
</script>
@endsection