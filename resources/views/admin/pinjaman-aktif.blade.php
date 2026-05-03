{{--
============================================================
PINJAMAN AKTIF — Dashboard admin: gadai status=aktif
============================================================
Menampilkan daftar pinjaman yang sedang berjalan dengan
indikator warna jatuh tempo: Biru/Kuning/Merah.
--}}
@extends('layouts.admin')

@section('content')
    <div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto">

        {{-- Header Halaman --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Pinjaman Aktif</h2>
                <p class="text-sm text-slate-500 font-medium">Monitoring seluruh gadai yang sedang berjalan.</p>
            </div>
            {{-- Ringkasan Cepat --}}
            <div class="bg-blue-600 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg shadow-blue-200">
                Total: {{ $daftarPinjaman->count() }} Pinjaman Aktif
            </div>
        </header>

        @if($daftarPinjaman->isEmpty())
            <div class="bg-white rounded-[2rem] p-12 text-center border border-slate-50 shadow-sm">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-emerald-400 text-4xl">check_circle</span>
                </div>
                <h3 class="text-lg font-black text-slate-900 mb-2">Tidak Ada Pinjaman Aktif</h3>
                <p class="text-sm text-slate-400 font-medium">Semua pinjaman telah diselesaikan.</p>
            </div>
        @else
            {{-- Tabel Pinjaman --}}
            <div class="bg-white rounded-[2rem] border border-slate-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] border-b border-slate-50">
                                <th class="py-5 px-6">Nasabah</th>
                                <th class="py-5 px-6">Barang</th>
                                <th class="py-5 px-6">Pinjaman</th>
                                <th class="py-5 px-6">Bunga</th>
                                <th class="py-5 px-6">Total Tebus</th>
                                <th class="py-5 px-6">Jatuh Tempo</th>
                                <th class="py-5 px-6">Status</th>
                                <th class="py-5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($daftarPinjaman as $pinjaman)
                                @php
                                    // Hitung sisa hari dan tentukan warna
                                    $sisaHari = $pinjaman->tanggal_jatuh_tempo ? now()->diffInDays($pinjaman->tanggal_jatuh_tempo, false) : 999;
                                    $totalTebus = $pinjaman->nominal_pinjaman + ($pinjaman->nominal_pinjaman * ($pinjaman->persentase_bunga ?? 0) / 100);

                                    if ($sisaHari < 0) {
                                        $warnaBadge = 'bg-red-100 text-red-700 font-black';
                                        $labelSisa = 'LEWAT ' . abs($sisaHari) . 'H';
                                    } elseif ($sisaHari <= 2) {
                                        $warnaBadge = 'bg-amber-100 text-amber-700 animate-pulse';
                                        $labelSisa = 'SISA ' . $sisaHari . 'H';
                                    } else {
                                        $warnaBadge = 'bg-blue-100 text-blue-700';
                                        $labelSisa = 'SISA ' . $sisaHari . 'H';
                                    }
                                @endphp
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    {{-- Nama Nasabah --}}
                                    <td class="py-5 px-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-[10px]">
                                                {{ substr($pinjaman->pemilik->nama_lengkap ?? 'N', 0, 2) }}
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-900">
                                                    {{ $pinjaman->pemilik->nama_lengkap ?? '-' }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $pinjaman->pemilik->nomor_wa ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    {{-- Deskripsi Barang --}}
                                    <td class="py-5 px-6">
                                        <p class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                            {{ $pinjaman->deskripsi_barang }}</p>
                                        <p class="text-[10px] text-slate-400">#{{ $pinjaman->kode_booking }}</p>
                                    </td>
                                    {{-- Nominal --}}
                                    <td class="py-5 px-6 text-xs font-black text-slate-900">
                                        Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                                    </td>
                                    {{-- Bunga --}}
                                    <td class="py-5 px-6 text-xs font-bold text-slate-600">{{ $pinjaman->persentase_bunga ?? 0 }}%
                                    </td>
                                    {{-- Total Tebus --}}
                                    <td class="py-5 px-6 text-xs font-black text-blue-600">
                                        Rp {{ number_format($totalTebus, 0, ',', '.') }}
                                    </td>
                                    {{-- Jatuh Tempo --}}
                                    <td class="py-5 px-6 text-xs font-bold text-slate-900">
                                        {{ $pinjaman->tanggal_jatuh_tempo ? $pinjaman->tanggal_jatuh_tempo->format('d M Y') : '-' }}
                                    </td>
                                    {{-- Status Warna --}}
                                    <td class="py-5 px-6">
                                        <span
                                            class="{{ $warnaBadge }} px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest">
                                            {{ $labelSisa }}
                                        </span>
                                    </td>
                                    {{-- Tombol Aksi --}}
                                    <td class="py-5 px-6 text-right">
                                        <a href="{{ route('admin.detail', $pinjaman->id) }}"
                                            class="inline-flex items-center gap-1 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold hover:bg-blue-600 transition shadow-sm">
                                            <span class="material-symbols-outlined text-sm">settings</span>
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection