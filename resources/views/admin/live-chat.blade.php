{{--
============================================================
LIVE CHAT ADMIN — Daftar semua nasabah + filter lengkap
============================================================
Filter: Belum Dibaca / Sudah Dibaca / Belum Bayar / Sudah Bayar
Badge merah: jumlah pesan belum dibaca per nasabah
Search: real-time cari nama nasabah, barang, kode booking
--}}
@extends('layouts.admin')

@section('content')
{{-- Container utama dirampingkan (p-8 menjadi p-4 md:p-6, space-y-8 ke space-y-6) --}}
<div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Live Chat</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola percakapan dengan seluruh nasabah.</p>
        </div>

        {{-- Filter Tabs: Padding dirampingkan (px-4 py-2 menjadi px-3 py-1.5) --}}
        <div class="flex flex-wrap gap-1.5">
            @php
                $filters = [
                    ['label' => 'Semua',         'value' => 'semua'],
                    ['label' => 'Belum Dibaca',  'value' => 'belum_dibaca'],
                    ['label' => 'Sudah Dibaca',  'value' => 'sudah_dibaca'],
                    ['label' => 'Belum Bayar',   'value' => 'belum_bayar'],
                    ['label' => 'Sudah Bayar',   'value' => 'sudah_bayar'],
                ];
                $currentFilter = request('filter', 'semua');
            @endphp
            @foreach($filters as $f)
                <a href="{{ route('admin.chat', ['filter' => $f['value']]) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-bold transition-all
                          {{ $currentFilter === $f['value']
                              ? 'bg-blue-600 text-white shadow-md'
                              : 'bg-white text-slate-500 border border-slate-100 hover:bg-slate-50' }}">
                    {{ $f['label'] }}
                </a>
            @endforeach
        </div>
    </header>

    {{-- [KOMENTAR INDO] Wrapper Alpine.js untuk fitur pencarian real-time --}}
    <div x-data="{
            searchQuery: '',
            {{-- [KOMENTAR INDO] Data setiap chat disimpan sebagai array agar bisa difilter di sisi klien --}}
            chats: [
                @foreach($daftarChat as $chat)
                {
                    nama: '{{ addslashes(strtolower($chat->pemilik->nama_lengkap ?? '')) }}',
                    barang: '{{ addslashes(strtolower($chat->deskripsi_barang)) }}',
                    kode: '{{ addslashes(strtolower($chat->kode_booking)) }}'
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ],
            {{-- [KOMENTAR INDO] Fungsi cek apakah item ke-i cocok dengan query pencarian --}}
            cocok(i) {
                const q = this.searchQuery.toLowerCase().trim();
                if (!q) return true;
                const c = this.chats[i];
                return c.nama.includes(q) || c.barang.includes(q) || c.kode.includes(q);
            },
            {{-- [KOMENTAR INDO] Hitung berapa item yang cocok agar bisa tampilkan pesan kosong --}}
            get adaHasil() {
                return this.chats.some((_, i) => this.cocok(i));
            }
        }">

        {{-- [KOMENTAR INDO] Search Bar dengan ikon dan tombol clear --}}
        <div class="relative mb-4">
            {{-- Ikon kaca pembesar di sisi kiri --}}
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none select-none">search</span>
            <input
                type="text"
                x-model="searchQuery"
                placeholder="Cari nama nasabah, barang, atau kode booking…"
                class="w-full pl-9 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition"
            />
            {{-- Tombol X untuk menghapus isi search, hanya muncul jika ada isi --}}
            <button
                x-show="searchQuery.length > 0"
                @click="searchQuery = ''"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                style="display: none;"
            >
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        @if($daftarChat->isEmpty())
            {{-- Tampilan kosong jika belum ada chat sama sekali --}}
            <div class="bg-white rounded-xl p-8 text-center border border-slate-100 shadow-sm">
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-blue-400 text-2xl">forum</span>
                </div>
                <h3 class="text-sm font-black text-slate-900 mb-1">Tidak Ada Percakapan</h3>
                <p class="text-xs text-slate-400 font-medium">Belum ada pengajuan gadai dari nasabah untuk filter ini.</p>
            </div>
        @else
            {{-- Daftar Chat --}}
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden divide-y divide-slate-50">
                @foreach($daftarChat as $index => $chat)
                    {{-- [KOMENTAR INDO] Tiap baris punya state sendiri (dropdown & modal hapus) --}}
                    {{-- x-show memanggil cocok(index) untuk filter berdasarkan searchQuery --}}
                    <div class="relative group hover:bg-blue-50/50 transition-all flex items-center justify-between"
                         x-data="{ showDeleteModal: false, showDropdown: false }"
                         x-show="cocok({{ $index }})"
                         style="display: flex;">

                        {{-- Anchor link utama ke ruang chat --}}
                        <a href="{{ route('admin.chat.room', $chat->id) }}"
                           class="flex-1 flex items-center gap-3 p-3 md:p-4 min-w-0">

                            {{-- Avatar inisial nama nasabah --}}
                            <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-[10px] flex-shrink-0 shadow-sm uppercase">
                                {{ substr($chat->pemilik->nama_lengkap ?? 'N', 0, 2) }}
                            </div>

                            {{-- Info nasabah, barang, status --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs font-bold text-slate-900">{{ $chat->pemilik->nama_lengkap ?? '-' }}</h3>
                                    @php
                                        $statusBadge = [
                                            'menunggu'  => 'bg-amber-50 text-amber-600',
                                            'aktif'     => 'bg-blue-50 text-blue-600',
                                            'lunas'     => 'bg-emerald-50 text-emerald-600',
                                            'terlelang' => 'bg-red-50 text-red-600',
                                        ][$chat->status] ?? 'bg-slate-50 text-slate-600';
                                    @endphp
                                    <span class="{{ $statusBadge }} px-1.5 py-0.5 rounded-md text-[8px] font-black uppercase tracking-wider">
                                        {{ strtoupper($chat->status) }}
                                    </span>
                                </div>
                                <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">
                                    {{ $chat->deskripsi_barang }} · #{{ $chat->kode_booking }}
                                </p>
                            </div>

                            {{-- Badge jumlah pesan belum dibaca --}}
                            @if($chat->pesan_belum_dibaca > 0)
                                <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-md shadow-red-200 animate-pulse mr-2">
                                    <span class="text-[9px] font-black text-white">{{ $chat->pesan_belum_dibaca }}</span>
                                </div>
                            @endif
                        </a>

                        {{-- [KOMENTAR INDO] Tombol tiga titik untuk opsi hapus chat --}}
                        <div class="relative px-3 md:px-4 flex-shrink-0 z-10">
                            <button @click.prevent.stop="showDropdown = !showDropdown"
                                    class="text-slate-400 hover:text-slate-600 focus:outline-none p-1.5 rounded-full hover:bg-slate-100 transition active:scale-95">
                                <span class="material-symbols-outlined text-sm block">more_vert</span>
                            </button>

                            {{-- Dropdown menu opsi hapus --}}
                            <div x-show="showDropdown" @click.away="showDropdown = false" style="display: none;"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 class="absolute right-0 mt-1 w-32 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-20">
                                <button @click.prevent.stop="showDeleteModal = true; showDropdown = false"
                                        class="w-full text-left px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1.5 transition">
                                    <span class="material-symbols-outlined text-sm">delete</span> Hapus Chat
                                </button>
                            </div>
                        </div>

                        {{-- [KOMENTAR INDO] Modal konfirmasi hapus chat --}}
                        <div x-show="showDeleteModal" style="display: none;"
                             class="fixed inset-0 z-50 flex items-center justify-center text-left">
                            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                                 x-show="showDeleteModal"
                                 x-transition:enter="ease-out duration-300"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="ease-in duration-200"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 @click="showDeleteModal = false"></div>

                            <div class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full mx-4 shadow-2xl relative z-50 transform transition-all"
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
                                <h3 class="text-base font-black text-slate-900 text-center mb-1.5">Hapus Riwayat Chat?</h3>
                                <p class="text-xs text-slate-500 text-center mb-6 leading-relaxed">
                                    Apakah Anda yakin ingin menghapus seluruh riwayat chat untuk pengajuan
                                    <strong>{{ $chat->deskripsi_barang }}</strong> milik
                                    <strong>{{ $chat->pemilik->nama_lengkap ?? 'Nasabah' }}</strong>?
                                    Semua pesan akan dihapus secara permanen.
                                </p>

                                <div class="flex gap-2">
                                    <button @click="showDeleteModal = false" type="button"
                                            class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                        Batal
                                    </button>
                                    <form action="{{ route('admin.chat.hapus', $chat->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full px-4 py-2.5 bg-red-600 text-white rounded-xl text-xs font-bold hover:bg-red-700 transition shadow-lg shadow-red-200">
                                            Ya, Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach

                {{-- [KOMENTAR INDO] Tampilan "Tidak ditemukan" jika semua baris tersembunyi oleh search --}}
                <div class="p-8 text-center" x-show="searchQuery.trim() !== '' && !adaHasil" style="display: none;">
                    <span class="material-symbols-outlined text-3xl text-slate-300 block mb-2">search_off</span>
                    <p class="text-xs text-slate-400 font-bold">Tidak ada chat yang cocok dengan "<span x-text="searchQuery"></span>".</p>
                </div>
            </div>
        @endif

    </div>{{-- akhir wrapper Alpine.js pencarian --}}

</div>
@endsection
