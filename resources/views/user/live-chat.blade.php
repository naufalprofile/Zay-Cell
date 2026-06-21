{{--
============================================================
LIVE CHAT — Daftar percakapan nasabah
============================================================
Menampilkan semua barang gadai yang bisa di-chat.
Badge merah menunjukkan jumlah pesan belum dibaca dari admin.
--}}
@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto">

    {{-- Header Halaman & Filter --}}
    <header class="flex flex-col md:flex-row md:items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Live Chat</h2>
            <p class="text-sm text-slate-500 font-medium">Diskusikan taksiran harga dan negosiasi dengan Admin Zay Cell.</p>
        </div>
        
        {{-- Tombol Filter Status Chat --}}
        <div class="flex flex-wrap items-center gap-2" id="chatFilterContainer">
            <button data-filter="semua" class="filter-btn px-5 py-2.5 bg-blue-600 text-white font-bold text-sm rounded-xl shadow-sm transition">Semua</button>
            <button data-filter="belum_dibaca" class="filter-btn px-5 py-2.5 bg-white border border-slate-100 text-slate-500 font-semibold text-sm rounded-xl shadow-sm hover:bg-slate-50 transition">Belum Dibaca</button>
            <button data-filter="sudah_dibaca" class="filter-btn px-5 py-2.5 bg-white border border-slate-100 text-slate-500 font-semibold text-sm rounded-xl shadow-sm hover:bg-slate-50 transition">Sudah Dibaca</button>
        </div>
    </header>

    @if($daftarGadai->isEmpty())
        {{-- State kosong --}}
        <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-50 shadow-sm">
            <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-blue-400 text-4xl">forum</span>
            </div>
            <h3 class="text-lg font-black text-slate-900 mb-2">Belum Ada Percakapan</h3>
            <p class="text-sm text-slate-400 font-medium mb-6">Ajukan gadai terlebih dahulu, lalu Anda bisa chat dengan Admin.</p>
            <a href="/#ajukan" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                <span class="material-symbols-outlined text-sm">add</span>
                Ajukan Gadai Baru
            </a>
        </div>
    @else
        {{-- Daftar Chat per Barang --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-50 shadow-sm overflow-hidden divide-y divide-slate-50">
            @foreach($daftarGadai as $gadai)
                @php
                    // Menentukan status chat berdasarkan jumlah pesan yang belum dibaca
                    $chatStatus = $gadai->pesan_belum_dibaca > 0 ? 'belum_dibaca' : 'sudah_dibaca';
                @endphp
                <a href="{{ route('user.chat.room', $gadai->id) }}"
                   data-chat-status="{{ $chatStatus }}"
                   class="chat-item flex items-center gap-4 p-5 md:p-6 hover:bg-blue-50/50 transition-all group">

                    {{-- Foto Barang --}}
                    <div class="w-14 h-14 rounded-2xl overflow-hidden bg-slate-100 flex-shrink-0 shadow-sm">
                        <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                             alt="Barang gadai">
                    </div>

                    {{-- Info Barang --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-black text-slate-900 truncate">{{ $gadai->deskripsi_barang }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">#{{ $gadai->kode_booking }}</p>
                    </div>

                    {{-- Badge Status --}}
                    @php
                        $statusBadge = [
                            'menunggu'  => 'bg-amber-50 text-amber-600',
                            'negosiasi' => 'bg-purple-50 text-purple-600',
                            'aktif'     => 'bg-blue-50 text-blue-600',
                            'lunas'     => 'bg-emerald-50 text-emerald-600',
                            'terlelang' => 'bg-red-50 text-red-600',
                        ][$gadai->status] ?? 'bg-slate-50 text-slate-600';
                    @endphp
                    <span class="{{ $statusBadge }} px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest hidden md:inline">
                        {{ strtoupper($gadai->status) }}
                    </span>

                    {{-- Badge Pesan Belum Dibaca --}}
                    @if($gadai->pesan_belum_dibaca > 0)
                        <div class="w-7 h-7 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-lg shadow-red-200 animate-pulse">
                            <span class="text-[10px] font-black text-white">{{ $gadai->pesan_belum_dibaca }}</span>
                        </div>
                    @else
                        <span class="material-symbols-outlined text-slate-200 flex-shrink-0">chevron_right</span>
                    @endif
                </a>
            @endforeach

            {{-- State Kosong Saat Filter Tidak Menemukan Hasil (Disembunyikan secara default) --}}
            <div id="emptyFilterState" class="hidden p-16 text-center">
                <p class="text-sm text-slate-400 font-medium">Tidak ada percakapan ditemukan untuk filter ini.</p>
            </div>
        </div>
    @endif
</div>

{{-- Script JS untuk logika filter chat instan --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const chatItems = document.querySelectorAll('.chat-item');
        const emptyFilterState = document.getElementById('emptyFilterState'); // Elemen state kosong filter

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // 1. Reset tampilan semua tombol filter (kembali ke abu-abu putih)
                filterBtns.forEach(b => {
                    b.classList.remove('bg-blue-600', 'text-white');
                    b.classList.add('bg-white', 'text-slate-500');
                });
                
                // 2. Beri styling aktif (biru) pada tombol yang di-klik
                this.classList.remove('bg-white', 'text-slate-500');
                this.classList.add('bg-blue-600', 'text-white');

                // 3. Terapkan logika filtering ke daftar item chat
                const filterValue = this.getAttribute('data-filter');
                let visibleCount = 0; // Counter untuk chat yang ditampilkan

                chatItems.forEach(item => {
                    // Tampilkan item jika filternya "semua" ATAU status chat cocok dengan tombol
                    if (filterValue === 'semua' || item.getAttribute('data-chat-status') === filterValue) {
                        item.style.display = 'flex';
                        visibleCount++; // Tambahkan ke counter jika ditampilkan
                    } else {
                        item.style.display = 'none'; // Sembunyikan item yang tidak sesuai
                    }
                });

                // 4. Tampilkan atau sembunyikan state kosong jika tidak ada chat yang sesuai
                if (emptyFilterState) {
                    if (visibleCount === 0) {
                        emptyFilterState.classList.remove('hidden'); // Tampilkan pesan kosong
                    } else {
                        emptyFilterState.classList.add('hidden'); // Sembunyikan pesan kosong
                    }
                }
            });
        });
    });
</script>
@endsection
