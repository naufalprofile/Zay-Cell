{{--
============================================================
LIVE CHAT ADMIN — Daftar semua nasabah + filter lengkap
============================================================
Filter: Belum Dibaca / Sudah Dibaca / Belum Bayar / Sudah Bayar
Badge merah: jumlah pesan belum dibaca per nasabah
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

    @if($daftarChat->isEmpty())
        {{-- Tampilan kosong dirampingkan (p-16 menjadi p-8, rounded-2.5rem menjadi rounded-xl) --}}
        <div class="bg-white rounded-xl p-8 text-center border border-slate-100 shadow-sm">
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <span class="material-symbols-outlined text-blue-400 text-2xl">forum</span>
            </div>
            <h3 class="text-sm font-black text-slate-900 mb-1">Tidak Ada Percakapan</h3>
            <p class="text-xs text-slate-400 font-medium">Belum ada pengajuan gadai dari nasabah untuk filter ini.</p>
        </div>
    @else
        {{-- Daftar Chat: Padding item dirampingkan (p-6 menjadi p-3 md:p-4) --}}
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden divide-y divide-slate-50">
            @foreach($daftarChat as $chat)
                <a href="{{ route('admin.chat.room', $chat->id) }}"
                   class="flex items-center gap-3 p-3 md:p-4 hover:bg-blue-50/50 transition-all group">

                    {{-- Avatar Nasabah: Dirampingkan ke w-9 h-9 --}}
                    <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-[10px] flex-shrink-0 shadow-sm uppercase">
                        {{ substr($chat->pemilik->nama_lengkap ?? 'N', 0, 2) }}
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-xs font-bold text-slate-900">{{ $chat->pemilik->nama_lengkap ?? '-' }}</h3>
                            {{-- Badge Status Gadai --}}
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

                    {{-- Badge Pesan Belum Dibaca --}}
                    @if($chat->pesan_belum_dibaca > 0)
                        <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-md shadow-red-200 animate-pulse">
                            <span class="text-[9px] font-black text-white">{{ $chat->pesan_belum_dibaca }}</span>
                        </div>
                    @else
                        <span class="material-symbols-outlined text-slate-200 text-sm flex-shrink-0">chevron_right</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
