{{--
============================================================
BARANG GADAI SAYA — Daftar semua barang gadai nasabah
============================================================
Menampilkan grid kartu barang dengan filter status.
Setiap kartu menunjukkan foto, deskripsi, kode booking, dan status.
--}}
@extends('layouts.nasabah')

@section('content')
    <div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto">

        {{-- Header Halaman --}}
        <header class="space-y-6">
            {{-- Baris Atas: Judul & Pencarian --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Barang Gadai Saya</h2>
                    <p class="text-sm text-slate-500 font-medium">Pantau semua barang jaminan Anda di sini.</p>
                </div>

                <div class="w-full md:w-auto">
                    <form action="{{ route('user.barang') }}" method="GET" class="relative flex items-center w-full md:w-80">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/barang/kode..." class="w-full pl-5 pr-14 py-3 bg-white border border-slate-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm text-sm font-medium transition-all">
                        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-sm flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">search</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Baris Bawah: Filter Status & Tombol Tambah --}}
            <div class="flex flex-wrap items-center gap-4">
                {{-- Filter Status (Pill Tabs) --}}
                <div class="flex flex-wrap gap-2">
                @php
                    // Konfigurasi filter tab: label dan nilai query string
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
                            <a href="{{ route('user.barang', ['status' => $f['value'], 'search' => request('search')]) }}"
                               class="px-4 py-2 rounded-full text-xs font-bold transition-all
                                      {{ $currentFilter === $f['value']
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                    : 'bg-white text-slate-500 border border-slate-100 hover:bg-slate-50' }}">
                                {{ $f['label'] }}
                            </a>
                @endforeach
                </div>

                {{-- Tombol Ajukan Gadai Baru (Bersebelahan) --}}
                <a href="{{ route('user.gadai.buat') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-2 bg-blue-600 text-white rounded-full font-bold text-[11px] hover:bg-blue-700 hover:-translate-y-0.5 transition-all shadow-md shadow-blue-200/50">
                    <span class="material-symbols-outlined text-[14px]">add_circle</span>
                    Ajukan Gadai Baru
                </a>
            </div>
        </header>

        {{-- Grid Kartu Barang --}}
        @if($daftarGadai->isEmpty())
            {{-- State kosong --}}
            <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-50 shadow-sm">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-slate-200 text-4xl">inventory_2</span>
                </div>
                <h3 class="text-lg font-black text-slate-900 mb-2">Belum Ada Barang</h3>
                <p class="text-sm text-slate-400 font-medium mb-6">Anda belum memiliki barang gadai untuk filter ini.</p>
                <a href="{{ route('user.gadai.buat') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Ajukan Gadai Baru
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($daftarGadai as $gadai)
                    @php
                        // Konfigurasi badge status (warna berbeda per status)
                        $statusConfig = [
                            'menunggu' => ['label' => 'PENDING', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                            'negosiasi' => ['label' => 'NEGOSIASI', 'color' => 'bg-purple-50 text-purple-600 border-purple-100'],
                            'aktif' => ['label' => 'DIGADAI', 'color' => 'bg-blue-50 text-blue-600 border-blue-100'],
                            'lunas' => ['label' => 'LUNAS', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                            'terlelang' => ['label' => 'TERLELANG', 'color' => 'bg-red-50 text-red-600 border-red-100'],
                        ][$gadai->status] ?? ['label' => strtoupper($gadai->status), 'color' => 'bg-slate-50 text-slate-600 border-slate-100'];
                    @endphp

                    <div class="bg-white rounded-[2rem] border border-slate-50 shadow-sm overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        {{-- Foto Barang Utama --}}
                        <div class="aspect-video overflow-hidden bg-slate-100">
                            <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                 alt="Foto barang {{ $gadai->deskripsi_barang }}">
                        </div>

                        {{-- Info Barang --}}
                        <div class="p-5 space-y-3.5">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-black text-slate-900 truncate">{{ $gadai->deskripsi_barang }}</h3>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">#{{ $gadai->kode_booking }}</p>
                                </div>
                                {{-- Badge Status --}}
                                <span class="{{ $statusConfig['color'] }} px-3 py-1 rounded-full text-[9px] font-black uppercase border tracking-widest whitespace-nowrap">
                                    {{ $statusConfig['label'] }}
                                </span>
                            </div>

                            {{-- Info Finansial (jika sudah ada) --}}
                            @if($gadai->nominal_pinjaman)
                                <div class="bg-slate-50 rounded-xl p-3 flex justify-between items-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Pinjaman</span>
                                    <span class="text-sm font-black text-slate-900">Rp {{ number_format($gadai->nominal_pinjaman, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            {{-- Tombol Aksi --}}
                            <div class="flex gap-2">
                                <a href="{{ route('user.detail', $gadai->id) }}"
                                   class="flex-1 py-2.5 bg-slate-900 text-white rounded-xl text-center text-xs font-bold hover:bg-blue-600 transition shadow-sm">
                                    Detail
                                </a>
                                <a href="{{ route('user.chat.room', $gadai->id) }}"
                                   class="flex-1 py-2.5 bg-blue-50 text-blue-600 rounded-xl text-center text-xs font-bold hover:bg-blue-100 transition">
                                    <span class="material-symbols-outlined text-[14px] align-middle mr-1">forum</span>Chat
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
