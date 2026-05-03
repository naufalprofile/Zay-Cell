{{--
============================================================
BARANG GADAI — Admin: seluruh barang dari semua nasabah
============================================================
Filter: Status + Search (nama nasabah, deskripsi, kode booking)
--}}
@extends('layouts.admin')

@section('content')
    <div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

        {{-- Header + Search --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Seluruh Barang Gadai</h2>
                <p class="text-sm text-slate-500 font-medium">Database lengkap semua barang dari seluruh nasabah.</p>
            </div>

            {{-- Search Bar --}}
            <form action="{{ route('admin.barang') }}" method="GET" class="flex gap-2">
                <input type="hidden" name="status" value="{{ request('status', 'semua') }}">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama/barang/kode..."
                    class="bg-white border border-slate-100 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none w-64">
                <button type="submit"
                    class="px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                    <span class="material-symbols-outlined text-sm">search</span>
                </button>
            </form>
        </header>

        {{-- Filter Status Tabs --}}
        <div class="flex flex-wrap gap-2">
            @php
                $filters = [
                    ['label' => 'Semua', 'value' => 'semua'],
                    ['label' => 'Pending', 'value' => 'menunggu'],
                    ['label' => 'Aktif', 'value' => 'aktif'],
                    ['label' => 'Lunas', 'value' => 'lunas'],
                    ['label' => 'Terlelang', 'value' => 'terlelang'],
                ];
                $currentFilter = request('status', 'semua');
            @endphp
            @foreach($filters as $f)
                <a href="{{ route('admin.barang', ['status' => $f['value'], 'cari' => request('cari')]) }}" class="px-4 py-2 rounded-full text-xs font-bold transition-all
                              {{ $currentFilter === $f['value']
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                : 'bg-white text-slate-500 border border-slate-100 hover:bg-slate-50' }}">
                    {{ $f['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Tabel Barang --}}
        @if($daftarBarang->isEmpty())
            <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-50 shadow-sm">
                <p class="text-sm text-slate-400 font-medium">Tidak ada barang ditemukan untuk filter ini.</p>
            </div>
        @else
            <div class="bg-white rounded-[2.5rem] border border-slate-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] border-b border-slate-50">
                                <th class="py-5 px-6">Foto</th>
                                <th class="py-5 px-6">Nasabah</th>
                                <th class="py-5 px-6">Barang</th>
                                <th class="py-5 px-6">Pinjaman</th>
                                <th class="py-5 px-6">Status</th>
                                <th class="py-5 px-6">Tanggal</th>
                                <th class="py-5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($daftarBarang as $barang)
                                @php
                                    $statusConfig = [
                                        'menunggu' => ['label' => 'PENDING', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                        'negosiasi' => ['label' => 'NEGOSIASI', 'color' => 'bg-purple-50 text-purple-600 border-purple-100'],
                                        'aktif' => ['label' => 'AKTIF', 'color' => 'bg-blue-50 text-blue-600 border-blue-100'],
                                        'lunas' => ['label' => 'LUNAS', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                        'terlelang' => ['label' => 'TERLELANG', 'color' => 'bg-red-50 text-red-600 border-red-100'],
                                    ][$barang->status] ?? ['label' => strtoupper($barang->status), 'color' => 'bg-slate-50 text-slate-600 border-slate-100'];
                                @endphp
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    <td class="py-4 px-6">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 shadow-sm">
                                            <img src="{{ asset('storage/' . $barang->foto_barang_1) }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="text-xs font-bold text-slate-900">{{ $barang->pemilik->nama_lengkap ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $barang->pemilik->nomor_wa ?? '-' }}</p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="text-xs font-bold text-slate-900 truncate max-w-[150px]">
                                            {{ $barang->deskripsi_barang }}</p>
                                        <p class="text-[10px] text-slate-400">#{{ $barang->kode_booking }}</p>
                                    </td>
                                    <td class="py-4 px-6 text-xs font-black text-slate-900">
                                        {{ $barang->nominal_pinjaman ? 'Rp ' . number_format($barang->nominal_pinjaman, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span
                                            class="{{ $statusConfig['color'] }} px-3 py-1.5 rounded-full text-[9px] font-black uppercase border tracking-widest">
                                            {{ $statusConfig['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-xs text-slate-500 font-medium">
                                        {{ $barang->created_at->format('d M Y') }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('admin.detail', $barang->id) }}"
                                            class="inline-flex items-center gap-1 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold hover:bg-blue-600 transition shadow-sm">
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