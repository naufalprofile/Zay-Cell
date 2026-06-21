{{--
============================================================
RIWAYAT TRANSAKSI — Admin: gadai lunas & terlelang
============================================================
Filter: Semua / Lunas / Terlelang
Ringkasan: total pendapatan bunga + jumlah transaksi selesai
--}}
@extends('layouts.admin')

@section('content')
    {{-- Container utama dirampingkan (p-6 menjadi p-4 md:p-6, space-y-6 ke space-y-4) --}}
    <div class="p-4 md:p-6 space-y-4 max-w-7xl mx-auto">

        {{-- Header & Fitur Aksi (Search & Export): Spacing dirampingkan --}}
        <header class="space-y-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Riwayat Transaksi</h2>
                    <p class="text-xs text-slate-500 font-medium">Arsip transaksi gadai yang telah diselesaikan.</p>
                </div>
                
                {{-- Tombol Ekspor Data: Ukuran padding & rounded dirampingkan --}}
                <div class="flex items-center gap-2 w-full md:w-auto">
                    {{-- Tombol PDF --}}
                    <a href="{{ route('admin.riwayat.pdf', request()->all()) }}" target="_blank"
                       class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold shadow-md shadow-slate-100 hover:scale-105 active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                        Cetak PDF
                    </a>
                    {{-- Tombol Excel (CSV) --}}
                    <a href="{{ route('admin.riwayat.excel', request()->all()) }}"
                       class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-50 hover:scale-105 active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-sm">description</span>
                        Ekspor Excel
                    </a>
                </div>
            </div>

            {{-- Bar Pencarian & Filter: Diperkecil padding dan radius sudutnya --}}
            <div class="flex flex-col lg:flex-row gap-3 items-center justify-between bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                {{-- Bar Pencarian & Filter Tanggal --}}
                <div class="flex-1 w-full lg:max-w-xl">
                    <form action="{{ route('admin.riwayat') }}" method="GET" class="flex flex-col md:flex-row gap-2">
                        {{-- Mempertahankan filter status saat mencari --}}
                        <input type="hidden" name="filter" value="{{ request('filter', 'semua') }}">
                        
                        {{-- Input Pencarian Teks --}}
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                            <input
                                name="cari"
                                value="{{ request('cari') }}"
                                class="w-full pl-9 pr-3 py-2 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-100 transition-all text-xs font-bold text-slate-700"
                                placeholder="Cari nasabah atau barang..."
                                type="text"
                            >
                        </div>
 
                        {{-- Input Filter Tanggal --}}
                        <div class="relative">
                            <input
                                name="tanggal"
                                type="date"
                                value="{{ request('tanggal') }}"
                                onchange="this.form.submit()"
                                class="w-full md:w-auto px-3 py-2 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-100 transition-all text-xs font-bold text-slate-700 cursor-pointer"
                                title="Filter berdasarkan tanggal"
                            >
                        </div>
                        
                        {{-- Tombol Cari --}}
                        <button type="submit" class="hidden md:block px-4 py-2 bg-secondary text-white rounded-xl text-xs font-bold hover:opacity-90 transition-all shadow-sm">
                            Cari
                        </button>
                    </form>
                </div>

                {{-- Filter Tabs (Lunas / Terlelang) --}}
                <div class="flex gap-1 p-1 bg-slate-50 rounded-xl w-full lg:w-auto overflow-x-auto">
                    @php
                        $filters = [
                            ['label' => 'Semua', 'value' => 'semua'],
                            ['label' => 'Lunas', 'value' => 'lunas'],
                            ['label' => 'Terlelang', 'value' => 'terlelang'],
                        ];
                        $currentFilter = request('filter', 'semua');
                    @endphp
                    @foreach($filters as $f)
                            <a href="{{ route('admin.riwayat', array_merge(request()->all(), ['filter' => $f['value']])) }}" 
                               class="flex-1 lg:flex-none px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider transition-all text-center
                                           {{ $currentFilter === $f['value']
                        ? 'bg-white text-blue-600 shadow-sm'
                        : 'text-slate-400 hover:text-slate-600' }}">
                                {{ $f['label'] }}
                            </a>
                    @endforeach
                </div>
            </div>
        </header>

        {{-- Kartu Ringkasan: Gap dan padding dirampingkan --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Total Transaksi</span>
                <p class="text-2xl font-black text-slate-900 mt-1">{{ $daftarRiwayat->count() }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest">Pendapatan Bunga</span>
                <p class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-slate-900 p-4 rounded-xl text-white shadow-md">
                <span class="text-[9px] font-bold text-white/50 uppercase tracking-widest">Barang Terlelang</span>
                <p class="text-2xl font-black mt-1">{{ $daftarRiwayat->where('status', 'terlelang')->count() }}</p>
            </div>
        </section>

        {{-- Tabel Riwayat: Spacing & padding dirampingkan --}}
        @if($daftarRiwayat->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-slate-100 shadow-sm">
                <p class="text-xs text-slate-400 font-medium">Belum ada riwayat transaksi untuk filter ini.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] border-b border-slate-50">
                                <th class="py-3 px-4">Nasabah</th>
                                <th class="py-3 px-4">Barang</th>
                                <th class="py-3 px-4">Pinjaman</th>
                                <th class="py-3 px-4">Bunga</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($daftarRiwayat as $riwayat)
                                @php
                                    $statusBadge = $riwayat->status === 'lunas'
                                        ? 'bg-emerald-50 text-emerald-600 border-emerald-100'
                                        : 'bg-red-50 text-red-600 border-red-100';
                                @endphp
                                <tr class="group hover:bg-slate-50/50 transition-all" x-data="{ showDeleteModal: false, showDropdown: false }">
                                    <td class="py-3 px-4">
                                        <p class="text-xs font-bold text-slate-900">{{ $riwayat->pemilik->nama_lengkap ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                            {{ $riwayat->deskripsi_barang }}</p>
                                        <p class="text-[10px] text-slate-400">#{{ $riwayat->kode_booking }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-xs font-black text-slate-900">
                                        Rp {{ number_format($riwayat->nominal_pinjaman, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-xs font-bold text-slate-600">{{ $riwayat->persentase_bunga ?? 0 }}%
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="{{ $statusBadge }} px-2 py-0.5 rounded-lg text-[9px] font-black uppercase border tracking-wider">
                                            {{ strtoupper($riwayat->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-xs font-bold text-slate-500">
                                        {{ $riwayat->updated_at->format('d M Y') }}</td>
                                    {{-- Tombol Aksi: Ditambahkan opsi titik tiga untuk Hapus Data --}}
                                    <td class="py-3 px-4 text-right relative">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.detail', $riwayat->id) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-[10px] font-bold hover:bg-slate-200 transition">
                                                Detail
                                            </a>
                                            
                                            <!-- Titik Tiga Dropdown -->
                                            <div class="relative">
                                                <button @click="showDropdown = !showDropdown" @click.outside="showDropdown = false"
                                                    class="p-2 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors flex items-center justify-center">
                                                    <span class="material-symbols-outlined text-lg">more_vert</span>
                                                </button>

                                                <!-- Dropdown Menu -->
                                                <div x-show="showDropdown" style="display: none;"
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="transform opacity-0 scale-95"
                                                     x-transition:enter-end="transform opacity-100 scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="transform opacity-100 scale-100"
                                                     x-transition:leave-end="transform opacity-0 scale-95"
                                                     class="absolute right-0 mt-2 w-36 bg-white rounded-xl shadow-lg border border-slate-100 z-40 overflow-hidden text-left">
                                                    <button @click="showDeleteModal = true; showDropdown = false"
                                                        class="w-full px-4 py-2.5 text-[11px] font-bold text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors text-left">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                        Hapus Data
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Modal Konfirmasi Hapus --}}
                                        <div x-show="showDeleteModal" style="display: none;"
                                             class="fixed inset-0 z-50 flex items-center justify-center text-left">
                                            <!-- Backdrop -->
                                            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                                                 x-show="showDeleteModal"
                                                 x-transition:enter="ease-out duration-300"
                                                 x-transition:enter-start="opacity-0"
                                                 x-transition:enter-end="opacity-100"
                                                 x-transition:leave="ease-in duration-200"
                                                 x-transition:leave-start="opacity-100"
                                                 x-transition:leave-end="opacity-0"
                                                 @click="showDeleteModal = false"></div>
                                            
                                            <!-- Modal Box -->
                                            <div class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full mx-4 shadow-2xl relative z-10 transform transition-all"
                                                 x-show="showDeleteModal"
                                                 x-transition:enter="ease-out duration-300"
                                                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                 x-transition:leave="ease-in duration-200"
                                                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                                                
                                                <div class="w-14 h-14 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-4 border border-red-100">
                                                    <span class="material-symbols-outlined text-3xl">delete_forever</span>
                                                </div>
                                                <h3 class="text-base font-black text-slate-900 text-center mb-1.5">Hapus Data Riwayat?</h3>
                                                <p class="text-xs text-slate-500 text-center mb-6 leading-relaxed">Anda yakin ingin menghapus <strong>{{ $riwayat->deskripsi_barang }}</strong> milik <strong>{{ $riwayat->pemilik->nama_lengkap ?? 'Nasabah' }}</strong>? Data yang dihapus tidak bisa dikembalikan.</p>
                                                
                                                <div class="flex gap-2">
                                                    <button @click="showDeleteModal = false" type="button"
                                                        class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                                        Batal
                                                    </button>
                                                    <form action="{{ route('admin.gadai.hapus', $riwayat->id) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="w-full px-4 py-2.5 bg-red-500 text-white rounded-xl text-xs font-bold hover:bg-red-600 transition shadow-sm shadow-red-200">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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