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
    <header>
        <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Tagihan & Jatuh Tempo</h2>
        <p class="text-sm text-slate-500 font-medium">Pantau deadline penebusan barang Anda agar tidak terlewat.</p>
    </header>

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
                    // Hitung sisa hari menuju jatuh tempo
                    $sisaHari = now()->diffInDays($tagihan->tanggal_jatuh_tempo, false);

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

                <div class="rounded-[2rem] border {{ $warnaCard }} shadow-sm overflow-hidden">
                    <div class="p-6 md:p-8">
                        <div class="flex flex-col md:flex-row md:items-center gap-6">

                            {{-- Foto & Deskripsi Barang --}}
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-100 shadow-sm flex-shrink-0">
                                    <img src="{{ asset('storage/' . $tagihan->foto_barang_1) }}"
                                         class="w-full h-full object-cover" alt="Barang gadai">
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-black text-slate-900 truncate">{{ $tagihan->deskripsi_barang }}</h3>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">#{{ $tagihan->kode_booking }}</p>
                                </div>
                            </div>

                            {{-- Info Finansial --}}
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 flex-shrink-0">
                                <div class="bg-white/80 rounded-xl p-3 text-center border border-slate-100/50">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Pinjaman</p>
                                    <p class="text-sm font-black text-slate-900">Rp {{ number_format($tagihan->nominal_pinjaman, 0, ',', '.') }}</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-3 text-center border border-slate-100/50">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Bunga</p>
                                    <p class="text-sm font-black text-slate-900">{{ $tagihan->persentase_bunga ?? 0 }}%</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-3 text-center border border-slate-100/50">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Total Tebus</p>
                                    <p class="text-sm font-black text-blue-600">Rp {{ number_format($totalTebus, 0, ',', '.') }}</p>
                                </div>
                                <div class="bg-white/80 rounded-xl p-3 text-center border border-slate-100/50">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Jatuh Tempo</p>
                                    <p class="text-xs font-black text-slate-900">{{ $tagihan->tanggal_jatuh_tempo->format('d M Y') }}</p>
                                </div>
                            </div>

                            {{-- Badge Status Warna --}}
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="{{ $warnaBadge }} px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    <span class="material-symbols-outlined text-sm">{{ $iconStatus }}</span>
                                    {{ $labelStatus }}
                                </span>
                            </div>
                        </div>

                        {{-- Progress Bar Visual --}}
                        <div class="mt-6">
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="{{ $warnaProgress }} h-full rounded-full transition-all duration-700" style="width: {{ $progressPersen }}%"></div>
                            </div>
                            <div class="flex justify-between mt-2 text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                <span>Tanggal Pinjam: {{ $tagihan->created_at->format('d M Y') }}</span>
                                <span>Deadline: {{ $tagihan->tanggal_jatuh_tempo->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
