{{--
============================================================
LIVE CHAT — Daftar percakapan nasabah
============================================================
Menampilkan percakapan barang gadai yang aktif memiliki riwayat pesan.
Badge merah menunjukkan jumlah pesan belum dibaca dari admin.
--}}
@extends('layouts.nasabah')

@section('content')
<x-toast />

<div class="p-4 md:p-5 space-y-4 max-w-5xl mx-auto">

    {{-- Header Halaman & Filter --}}
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Live Chat</h2>
            <p class="text-xs text-slate-500 font-medium">Diskusikan taksiran harga dan negosiasi dengan Admin Zay Cell.</p>
        </div>

        {{-- Tombol Filter Status Chat --}}
        <div class="flex flex-wrap items-center gap-1.5" id="chatFilterContainer">
            <button data-filter="semua" class="filter-btn px-3.5 py-2 bg-blue-600 text-white font-bold text-xs rounded-lg shadow-sm transition">Semua</button>
            <button data-filter="belum_dibaca" class="filter-btn px-3.5 py-2 bg-white border border-slate-200/80 text-slate-500 font-semibold text-xs rounded-lg hover:bg-slate-50 transition">Belum Dibaca</button>
            <button data-filter="sudah_dibaca" class="filter-btn px-3.5 py-2 bg-white border border-slate-200/80 text-slate-500 font-semibold text-xs rounded-lg hover:bg-slate-50 transition">Sudah Dibaca</button>
        </div>
    </header>

    @if($daftarGadai->isEmpty())
        {{-- State kosong --}}
        <div class="bg-white rounded-2xl p-10 text-center border border-slate-100 shadow-sm">
            <div class="w-14 h-14 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-chat-left-text text-blue-500 text-2xl"></i>
            </div>
            <h3 class="text-base font-black text-slate-900 mb-1">Belum Ada Percakapan</h3>
            <p class="text-xs text-slate-400 font-medium mb-4">Ajukan gadai terlebih dahulu, lalu Anda bisa chat dengan Admin.</p>
            <a href="{{ route('user.gadai.buat') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-xs hover:bg-blue-700 transition shadow-sm">
                <i class="bi bi-plus text-sm"></i>
                Ajukan Gadai Baru
            </a>
        </div>
    @else
        {{-- Daftar Chat per Barang (tanpa overflow-hidden agar dropdown titik tiga tidak terpotong) --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm divide-y divide-slate-100">
            @foreach($daftarGadai as $gadai)
                @php
                    // Sudah Dibaca = seluruh pesan dari nasabah sudah dilihat/dibaca oleh Admin
                    $chatStatus = $gadai->pesan_nasabah_belum_dibaca_admin > 0 ? 'belum_dibaca' : 'sudah_dibaca';
                    $statusBadge = [
                        'menunggu'  => 'bg-amber-50 text-amber-600',
                        'negosiasi' => 'bg-purple-50 text-purple-600',
                        'aktif'     => 'bg-blue-50 text-blue-600',
                        'lunas'     => 'bg-emerald-50 text-emerald-600',
                        'terlelang' => 'bg-red-50 text-red-600',
                    ][$gadai->status] ?? 'bg-slate-50 text-slate-600';
                @endphp

                <div class="chat-item relative group hover:bg-blue-50/40 transition-all flex items-center justify-between"
                     data-chat-status="{{ $chatStatus }}"
                     x-data="{ showDeleteModal: false, showDropdown: false }">

                    {{-- Anchor link utama ke ruang chat nasabah --}}
                    <a href="{{ route('user.chat.room', $gadai->id) }}"
                       class="flex-1 flex items-center gap-3 p-3.5 md:p-4 min-w-0">

                        {{-- Foto Barang --}}
                        <div class="w-11 h-11 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0">
                            <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}"
                                 class="w-full h-full object-cover"
                                 alt="Barang gadai" loading="lazy" decoding="async">
                        </div>

                        {{-- Info Barang --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 truncate">{{ $gadai->deskripsi_barang }}</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">#{{ $gadai->kode_booking }}</p>
                        </div>

                        {{-- Badge Status --}}
                        <span class="{{ $statusBadge }} px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest hidden sm:inline flex-shrink-0">
                            {{ strtoupper($gadai->status) }}
                        </span>

                        {{-- Badge Pesan Belum Dibaca --}}
                        @if($gadai->pesan_belum_dibaca > 0)
                            <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm animate-pulse">
                                <span class="text-[10px] font-black text-white">{{ $gadai->pesan_belum_dibaca }}</span>
                            </div>
                        @endif
                    </a>

                    {{-- Tombol Tiga Titik Aksi Hapus Chat --}}
                    <div class="relative pr-3 md:pr-4 flex-shrink-0 z-10">
                        <button @click.prevent.stop="showDropdown = !showDropdown"
                                class="text-slate-400 hover:text-slate-600 focus:outline-none p-1.5 rounded-lg hover:bg-slate-100 transition">
                            <i class="bi bi-three-dots-vertical text-sm block"></i>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="showDropdown" @click.away="showDropdown = false" style="display: none;"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             class="absolute right-3 top-full mt-1 w-32 bg-white rounded-xl shadow-xl border border-slate-100 py-1 z-30">
                            <button @click.prevent.stop="showDeleteModal = true; showDropdown = false"
                                    class="w-full text-left px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1.5 transition">
                                <i class="bi bi-trash3 text-xs"></i> Hapus Chat
                            </button>
                        </div>
                    </div>

                    {{-- Modal Konfirmasi Hapus Chat --}}
                    <div x-show="showDeleteModal" style="display: none;"
                         class="fixed inset-0 z-50 flex items-center justify-center text-left">
                        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
                             x-show="showDeleteModal"
                             @click="showDeleteModal = false"></div>

                        <div class="bg-white rounded-2xl p-5 max-w-xs w-full mx-4 shadow-2xl relative z-50"
                             x-show="showDeleteModal">

                            <div class="w-11 h-11 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-3 border border-red-100">
                                <i class="bi bi-trash3-fill text-xl"></i>
                            </div>
                            <h3 class="text-sm font-black text-slate-900 text-center mb-1">Hapus Riwayat Chat?</h3>
                            <p class="text-xs text-slate-500 text-center mb-4 leading-relaxed">
                                Riwayat percakapan untuk <strong>{{ $gadai->deskripsi_barang }}</strong> akan dihapus permanen.
                            </p>

                            <div class="flex gap-2">
                                <button @click="showDeleteModal = false" type="button"
                                        class="flex-1 px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                    Batal
                                </button>
                                <form action="{{ route('user.chat.hapus', $gadai->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full px-3 py-2 bg-red-600 text-white rounded-xl text-xs font-bold hover:bg-red-700 transition">
                                        Ya, Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach

            {{-- State Kosong Saat Filter Tidak Menemukan Hasil --}}
            <div id="emptyFilterState" class="hidden p-10 text-center">
                <p class="text-xs text-slate-400 font-medium">Tidak ada percakapan ditemukan untuk filter ini.</p>
            </div>
        </div>
    @endif
</div>

{{-- Script JS untuk logika filter chat instan --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const chatItems = document.querySelectorAll('.chat-item');
        const emptyFilterState = document.getElementById('emptyFilterState');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-blue-600', 'text-white');
                    b.classList.add('bg-white', 'text-slate-500');
                });

                this.classList.remove('bg-white', 'text-slate-500');
                this.classList.add('bg-blue-600', 'text-white');

                const filterValue = this.getAttribute('data-filter');
                let visibleCount = 0;

                chatItems.forEach(item => {
                    if (filterValue === 'semua' || item.getAttribute('data-chat-status') === filterValue) {
                        item.style.display = 'flex';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (emptyFilterState) {
                    emptyFilterState.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    });
</script>
@endsection
