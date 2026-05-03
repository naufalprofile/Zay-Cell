{{--
============================================================
RIWAYAT TRANSAKSI — Admin: gadai lunas & terlelang
============================================================
Filter: Semua / Lunas / Terlelang
Ringkasan: total pendapatan bunga + jumlah transaksi selesai
--}}
@extends('layouts.admin')

@section('content')
    <div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

        {{-- Header --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Riwayat Transaksi</h2>
                <p class="text-sm text-slate-500 font-medium">Arsip transaksi gadai yang telah diselesaikan.</p>
            </div>
            {{-- Filter Tabs --}}
            <div class="flex gap-2">
                @php
                    $filters = [
                        ['label' => 'Semua', 'value' => 'semua'],
                        ['label' => 'Lunas', 'value' => 'lunas'],
                        ['label' => 'Terlelang', 'value' => 'terlelang'],
                    ];
                    $currentFilter = request('filter', 'semua');
                @endphp
                @foreach($filters as $f)
                        <a href="{{ route('admin.riwayat', ['filter' => $f['value']]) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all
                                      {{ $currentFilter === $f['value']
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                    : 'bg-white text-slate-500 border border-slate-100 hover:bg-slate-50' }}">
                            {{ $f['label'] }}
                        </a>
                @endforeach
            </div>
        </header>

        {{-- Kartu Ringkasan --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-[2rem] border border-slate-50 shadow-sm">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Transaksi</span>
                <p class="text-3xl font-black text-slate-900 mt-2">{{ $daftarRiwayat->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-slate-50 shadow-sm">
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Pendapatan Bunga</span>
                <p class="text-3xl font-black text-emerald-600 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-slate-900 p-6 rounded-[2rem] text-white shadow-xl">
                <span class="text-[10px] font-bold text-white/50 uppercase tracking-widest">Barang Terlelang</span>
                <p class="text-3xl font-black mt-2">{{ $daftarRiwayat->where('status', 'terlelang')->count() }}</p>
            </div>
        </section>

        {{-- Tabel Riwayat --}}
        @if($daftarRiwayat->isEmpty())
            <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-50 shadow-sm">
                <p class="text-sm text-slate-400 font-medium">Belum ada riwayat transaksi untuk filter ini.</p>
            </div>
        @else
            <div class="bg-white rounded-[2.5rem] border border-slate-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] border-b border-slate-50">
                                <th class="py-5 px-6">Nasabah</th>
                                <th class="py-5 px-6">Barang</th>
                                <th class="py-5 px-6">Pinjaman</th>
                                <th class="py-5 px-6">Bunga</th>
                                <th class="py-5 px-6">Status</th>
                                <th class="py-5 px-6">Tanggal</th>
                                <th class="py-5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($daftarRiwayat as $riwayat)
                                @php
                                    $statusBadge = $riwayat->status === 'lunas'
                                        ? 'bg-emerald-50 text-emerald-600 border-emerald-100'
                                        : 'bg-red-50 text-red-600 border-red-100';
                                @endphp
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    <td class="py-5 px-6">
                                        <p class="text-xs font-bold text-slate-900">{{ $riwayat->pemilik->nama_lengkap ?? '-' }}</p>
                                    </td>
                                    <td class="py-5 px-6">
                                        <p class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                            {{ $riwayat->deskripsi_barang }}</p>
                                        <p class="text-[10px] text-slate-400">#{{ $riwayat->kode_booking }}</p>
                                    </td>
                                    <td class="py-5 px-6 text-xs font-black text-slate-900">
                                        Rp {{ number_format($riwayat->nominal_pinjaman, 0, ',', '.') }}
                                    </td>
                                    <td class="py-5 px-6 text-xs font-bold text-slate-600">{{ $riwayat->persentase_bunga ?? 0 }}%
                                    </td>
                                    <td class="py-5 px-6">
                                        <span
                                            class="{{ $statusBadge }} px-3 py-1.5 rounded-full text-[9px] font-black uppercase border tracking-widest">
                                            {{ strtoupper($riwayat->status) }}
                                        </span>
                                    </td>
                                    <td class="py-5 px-6 text-xs font-bold text-slate-500">
                                        {{ $riwayat->updated_at->format('d M Y') }}</td>
                                    <td class="py-5 px-6 text-right">
                                        <a href="{{ route('admin.detail', $riwayat->id) }}"
                                            class="inline-flex items-center gap-1 px-4 py-2 bg-slate-100 text-slate-700 rounded-xl text-[10px] font-bold hover:bg-slate-200 transition">
                                            Detail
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