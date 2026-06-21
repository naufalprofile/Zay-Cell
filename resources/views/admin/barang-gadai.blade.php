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
                                <tr class="group hover:bg-slate-50/50 transition-all" x-data="{ showDeleteModal: false, showDropdown: false }">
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
                                    <td class="py-4 px-6 text-right relative">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.detail', $barang->id) }}"
                                                class="inline-flex items-center gap-1 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-bold hover:bg-blue-600 transition shadow-sm">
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
                                                <h3 class="text-base font-black text-slate-900 text-center mb-1.5">Hapus Data Gadai?</h3>
                                                <p class="text-xs text-slate-500 text-center mb-6 leading-relaxed">Anda yakin ingin menghapus <strong>{{ $barang->deskripsi_barang }}</strong> milik <strong>{{ $barang->pemilik->nama_lengkap ?? 'Nasabah' }}</strong>? Data yang dihapus tidak bisa dikembalikan.</p>
                                                
                                                <div class="flex gap-2">
                                                    <button @click="showDeleteModal = false" type="button"
                                                        class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                                        Batal
                                                    </button>
                                                    <form action="{{ route('admin.gadai.hapus', $barang->id) }}" method="POST" class="flex-1">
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