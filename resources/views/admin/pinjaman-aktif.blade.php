{{--
============================================================
PINJAMAN AKTIF — Dashboard admin: gadai status=aktif
============================================================
Menampilkan daftar pinjaman yang sedang berjalan dengan
indikator warna jatuh tempo: Biru/Kuning/Merah.
--}}
@extends('layouts.admin')

@php
if (!function_exists('formatSisaWaktu')) {
    /**
     * Memformat sisa waktu jatuh tempo menjadi teks bahasa Indonesia yang mudah dipahami.
     * Mengembalikan array yang berisi label teks dan kelas CSS warna badge.
     * 
     * @param \Carbon\Carbon|string|null $tanggalJatuhTempo
     * @return array
     */
    function formatSisaWaktu($tanggalJatuhTempo) {
        if (!$tanggalJatuhTempo) {
            return [
                'label' => 'TIDAK ADA JATUH TEMPO',
                'warna' => 'bg-slate-100 text-slate-700 font-bold'
            ];
        }

        // Ambil waktu hari ini dengan jam diset ke 00:00:00 agar selisih hari presisi (integer)
        $hariIni = \Carbon\Carbon::today();
        
        // Konversi tanggal jatuh tempo ke objek Carbon di awal hari (00:00:00)
        $jatuhTempo = \Carbon\Carbon::parse($tanggalJatuhTempo)->startOfDay();

        // 1. KASUS: JATUH TEMPO LEWAT (PAST DUE)
        if ($hariIni->gt($jatuhTempo)) {
            $diffInDays = (int) $hariIni->diffInDays($jatuhTempo);
            $diffInMonths = (int) $hariIni->diffInMonths($jatuhTempo);
            
            if ($diffInMonths >= 1) {
                // Hitung sisa hari setelah dikurangi bulan penuh
                $tempDate = $jatuhTempo->copy()->addMonths($diffInMonths);
                $remainingDays = (int) $tempDate->diffInDays($hariIni);
                
                if ($remainingDays > 0) {
                    $label = "LEWAT {$diffInMonths} BULAN {$remainingDays} HARI";
                } else {
                    $label = "LEWAT {$diffInMonths} BULAN";
                }
            } else {
                $label = "LEWAT {$diffInDays} HARI";
            }
            
            return [
                'label' => $label,
                'warna' => 'bg-red-100 text-red-700 font-black'
            ];
        }

        // 2. KASUS: JATUH TEMPO HARI INI
        if ($hariIni->eq($jatuhTempo)) {
            return [
                'label' => 'JATUH TEMPO HARI INI',
                'warna' => 'bg-amber-100 text-amber-700 animate-pulse font-black'
            ];
        }

        // 3. KASUS: MASIH ADA SISA WAKTU (FUTURE)
        $diffInDays = (int) $hariIni->diffInDays($jatuhTempo);
        $diffInMonths = (int) $hariIni->diffInMonths($jatuhTempo);

        if ($diffInMonths >= 1) {
            // Hitung sisa hari setelah dikurangi bulan penuh
            $tempDate = $hariIni->copy()->addMonths($diffInMonths);
            $remainingDays = (int) $tempDate->diffInDays($jatuhTempo);
            
            if ($remainingDays > 0) {
                $label = "SISA {$diffInMonths} BULAN {$remainingDays} HARI";
            } else {
                $label = "SISA {$diffInMonths} BULAN";
            }
        } else {
            $label = "SISA {$diffInDays} HARI";
        }

        // Semua sisa waktu yang belum jatuh tempo diberi warna kuning/amber premium (sesuai instruksi gambar kedua)
        // Dan jika sisa hari sangat mepet (<= 2 hari), kita berikan efek kedip (pulse) agar menarik perhatian
        if ($diffInDays <= 2) {
            $warna = 'bg-amber-100 text-amber-800 border border-amber-300 animate-pulse font-black';
        } else {
            $warna = 'bg-amber-50 text-amber-800 border border-amber-200/60 font-bold';
        }

        return [
            'label' => $label,
            'warna' => $warna
        ];
    }
}
@endphp

@section('content')
    {{-- Container utama dirampingkan margin dan padding-nya (dari p-8 ke p-6, space-y-8 ke space-y-6) --}}
    <div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

        {{-- Header Halaman: Dibuat lebih ringkas dan proporsional --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Pinjaman Aktif</h2>
                <p class="text-xs text-slate-500 font-medium">Monitoring seluruh gadai yang sedang berjalan.</p>
            </div>
            {{-- Ringkasan Cepat: Ukuran badge dirampingkan --}}
            <div class="bg-blue-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-blue-100">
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
            {{-- Tabel Pinjaman: Spacing & padding dirampingkan (dari py-5 px-6 ke py-3 px-4) --}}
            <div class="bg-white rounded-[2rem] border border-slate-50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] border-b border-slate-50">
                                <th class="py-3 px-4">Nasabah</th>
                                <th class="py-3 px-4">Barang</th>
                                <th class="py-3 px-4">Pinjaman</th>
                                <th class="py-3 px-4">Bunga</th>
                                <th class="py-3 px-4">Total Tebus</th>
                                <th class="py-3 px-4">Jatuh Tempo</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($daftarPinjaman as $pinjaman)
                                @php
                                    // Panggil helper formatSisaWaktu untuk menghitung sisa waktu secara dinamis, rapi, dan presisi
                                    $infoStatus = formatSisaWaktu($pinjaman->tanggal_jatuh_tempo);
                                    $warnaBadge = $infoStatus['warna'];
                                    $labelSisa = $infoStatus['label'];

                                    // Hitung total tebusan
                                    $totalTebus = $pinjaman->nominal_pinjaman + ($pinjaman->nominal_pinjaman * ($pinjaman->persentase_bunga ?? 0) / 100);
                                @endphp
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    {{-- Nama Nasabah --}}
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            {{-- Ukuran inisial dirampingkan ke w-8 h-8 --}}
                                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-[10px]">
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
                                    <td class="py-3 px-4">
                                        <p class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                            {{ $pinjaman->deskripsi_barang }}</p>
                                        <p class="text-[10px] text-slate-400">#{{ $pinjaman->kode_booking }}</p>
                                    </td>
                                    {{-- Nominal --}}
                                    <td class="py-3 px-4 text-xs font-black text-slate-900">
                                        Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                                    </td>
                                    {{-- Bunga --}}
                                    <td class="py-3 px-4 text-xs font-bold text-slate-600">
                                        {{ $pinjaman->persentase_bunga ?? 0 }}%
                                    </td>
                                    {{-- Total Tebus --}}
                                    <td class="py-3 px-4 text-xs font-black text-blue-600">
                                        Rp {{ number_format($totalTebus, 0, ',', '.') }}
                                    </td>
                                    {{-- Jatuh Tempo --}}
                                    <td class="py-3 px-4 text-xs font-bold text-slate-900">
                                        {{ $pinjaman->tanggal_jatuh_tempo ? $pinjaman->tanggal_jatuh_tempo->format('d M Y') : '-' }}
                                    </td>
                                    {{-- Status Warna: Berwarna kuning/amber, sejajar (no wrap) dengan ikon jam --}}
                                    <td class="py-3 px-4">
                                        <span class="{{ $warnaBadge }} inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-wider whitespace-nowrap">
                                            @if(str_contains($labelSisa, 'SISA') || str_contains($labelSisa, 'HARI INI'))
                                                <span class="material-symbols-outlined text-[13px] flex-shrink-0">schedule</span>
                                            @elseif(str_contains($labelSisa, 'LEWAT'))
                                                <span class="material-symbols-outlined text-[13px] flex-shrink-0">warning</span>
                                            @endif
                                            <span>{{ $labelSisa }}</span>
                                        </span>
                                    </td>
                                    {{-- Tombol Aksi: Padding dirampingkan dari px-4 py-2 ke px-3 py-1.5 --}}
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('admin.detail', $pinjaman->id) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-900 text-white rounded-lg text-[10px] font-bold hover:bg-blue-600 transition shadow-sm">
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