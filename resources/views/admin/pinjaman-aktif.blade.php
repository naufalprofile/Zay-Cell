{{--
============================================================
PINJAMAN AKTIF — Dashboard admin: gadai status=aktif
============================================================
Menampilkan daftar pinjaman yang sedang berjalan dengan
indikator warna jatuh tempo: Biru/Kuning/Merah.
Fitur search real-time untuk cari nasabah/barang/kode.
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
    {{-- [KOMENTAR INDO] Container utama dirampingkan margin dan padding-nya --}}
    <div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

        {{-- [KOMENTAR INDO] Header Halaman --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Pinjaman Aktif</h2>
                <p class="text-xs text-slate-500 font-medium">Monitoring seluruh gadai yang sedang berjalan.</p>
            </div>
            {{-- [KOMENTAR INDO] Ringkasan jumlah pinjaman aktif --}}
            <div class="bg-blue-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-blue-100">
                Total: {{ $daftarPinjaman->count() }} Pinjaman Aktif
            </div>
        </header>

        {{-- [KOMENTAR INDO] Wrapper Alpine.js untuk fitur pencarian real-time --}}
        {{-- Data tiap pinjaman di-encode ke array JS agar bisa difilter di sisi klien tanpa reload --}}
        <div x-data="{
                searchQuery: '',
                {{-- [KOMENTAR INDO] Array data pinjaman untuk kebutuhan filter pencarian --}}
                items: [
                    @foreach($daftarPinjaman as $p)
                    {
                        nama: '{{ addslashes(strtolower($p->pemilik->nama_lengkap ?? '')) }}',
                        barang: '{{ addslashes(strtolower($p->deskripsi_barang)) }}',
                        kode: '{{ addslashes(strtolower($p->kode_booking)) }}',
                        wa: '{{ addslashes(strtolower($p->pemilik->nomor_wa ?? '')) }}'
                    }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ],
                {{-- [KOMENTAR INDO] Fungsi cek apakah baris ke-i cocok dengan kata kunci pencarian --}}
                cocok(i) {
                    const q = this.searchQuery.toLowerCase().trim();
                    if (!q) return true;
                    const c = this.items[i];
                    return c.nama.includes(q) || c.barang.includes(q) || c.kode.includes(q) || c.wa.includes(q);
                },
                {{-- [KOMENTAR INDO] Computed property: apakah ada minimal satu baris yg cocok --}}
                get adaHasil() {
                    return this.items.some((_, i) => this.cocok(i));
                }
            }">

            {{-- [KOMENTAR INDO] Search Bar — ikon kaca pembesar + input + tombol clear (X) --}}
            <div class="relative">
                {{-- Ikon kaca pembesar di sisi kiri --}}
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none select-none">search</span>
                <input
                    type="text"
                    x-model="searchQuery"
                    placeholder="Cari nama nasabah, barang, kode booking, atau nomor WA…"
                    class="w-full pl-9 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition"
                />
                {{-- [KOMENTAR INDO] Tombol X untuk menghapus isi search, hanya muncul jika ada isi --}}
                <button
                    x-show="searchQuery.length > 0"
                    @click="searchQuery = ''"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                    style="display: none;"
                >
                    <span class="material-symbols-outlined text-[16px]">close</span>
                </button>
            </div>

            @if($daftarPinjaman->isEmpty())
                {{-- [KOMENTAR INDO] Tampilan kosong jika belum ada pinjaman aktif --}}
                <div class="bg-white rounded-[2rem] p-12 text-center border border-slate-50 shadow-sm mt-4">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-emerald-400 text-4xl">check_circle</span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 mb-2">Tidak Ada Pinjaman Aktif</h3>
                    <p class="text-sm text-slate-400 font-medium">Semua pinjaman telah diselesaikan.</p>
                </div>
            @else
                {{-- [KOMENTAR INDO] Tabel Pinjaman Aktif --}}
                <div class="bg-white rounded-[2rem] border border-slate-50 shadow-sm overflow-hidden mt-4">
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
                                @foreach($daftarPinjaman as $index => $pinjaman)
                                    @php
                                        // [KOMENTAR INDO] Panggil helper formatSisaWaktu untuk menghitung sisa waktu secara dinamis
                                        $infoStatus = formatSisaWaktu($pinjaman->tanggal_jatuh_tempo);
                                        $warnaBadge = $infoStatus['warna'];
                                        $labelSisa = $infoStatus['label'];

                                        // [KOMENTAR INDO] Hitung total tebusan (nominal + bunga)
                                        $totalTebus = $pinjaman->nominal_pinjaman + ($pinjaman->nominal_pinjaman * ($pinjaman->persentase_bunga ?? 0) / 100);
                                    @endphp
                                    {{-- [KOMENTAR INDO] x-show memanggil cocok(index) untuk filter berdasarkan searchQuery --}}
                                    <tr class="group hover:bg-slate-50/50 transition-all"
                                        x-data="{ showDeleteModal: false, showDropdown: false }"
                                        x-show="cocok({{ $index }})">
                                        {{-- [KOMENTAR INDO] Nama Nasabah --}}
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-3">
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
                                        {{-- [KOMENTAR INDO] Deskripsi Barang --}}
                                        <td class="py-3 px-4">
                                            <p class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                                {{ $pinjaman->deskripsi_barang }}</p>
                                            <p class="text-[10px] text-slate-400">#{{ $pinjaman->kode_booking }}</p>
                                        </td>
                                        {{-- [KOMENTAR INDO] Nominal Pinjaman --}}
                                        <td class="py-3 px-4 text-xs font-black text-slate-900">
                                            Rp {{ number_format($pinjaman->nominal_pinjaman, 0, ',', '.') }}
                                        </td>
                                        {{-- [KOMENTAR INDO] Persentase Bunga --}}
                                        <td class="py-3 px-4 text-xs font-bold text-slate-600">
                                            {{ $pinjaman->persentase_bunga ?? 0 }}%
                                        </td>
                                        {{-- [KOMENTAR INDO] Total Tebus (nominal + bunga) --}}
                                        <td class="py-3 px-4 text-xs font-black text-blue-600">
                                            Rp {{ number_format($totalTebus, 0, ',', '.') }}
                                        </td>
                                        {{-- [KOMENTAR INDO] Tanggal Jatuh Tempo --}}
                                        <td class="py-3 px-4 text-xs font-bold text-slate-900">
                                            {{ $pinjaman->tanggal_jatuh_tempo ? $pinjaman->tanggal_jatuh_tempo->format('d M Y') : '-' }}
                                        </td>
                                        {{-- [KOMENTAR INDO] Status Jatuh Tempo dengan warna indikator --}}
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
                                        {{-- [KOMENTAR INDO] Tombol Aksi: Kelola + titik tiga untuk hapus --}}
                                        <td class="py-3 px-4 text-right relative">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.detail', $pinjaman->id) }}"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-900 text-white rounded-lg text-[10px] font-bold hover:bg-blue-600 transition shadow-sm">
                                                    <span class="material-symbols-outlined text-sm">settings</span>
                                                    Kelola
                                                </a>
                                                
                                                <!-- [KOMENTAR INDO] Titik Tiga Dropdown Hapus -->
                                                <div class="relative">
                                                    <button @click="showDropdown = !showDropdown" @click.outside="showDropdown = false"
                                                        class="p-2 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors flex items-center justify-center">
                                                        <span class="material-symbols-outlined text-lg">more_vert</span>
                                                    </button>

                                                    <!-- [KOMENTAR INDO] Dropdown Menu Opsi Hapus -->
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

                                            {{-- [KOMENTAR INDO] Modal Konfirmasi Hapus Data --}}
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
                                                    <p class="text-xs text-slate-500 text-center mb-6 leading-relaxed">Anda yakin ingin menghapus <strong>{{ $pinjaman->deskripsi_barang }}</strong> milik <strong>{{ $pinjaman->pemilik->nama_lengkap ?? 'Nasabah' }}</strong>? Data yang dihapus tidak bisa dikembalikan.</p>
                                                    
                                                    <div class="flex gap-2">
                                                        <button @click="showDeleteModal = false" type="button"
                                                            class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                                                            Batal
                                                        </button>
                                                        <form action="{{ route('admin.gadai.hapus', $pinjaman->id) }}" method="POST" class="flex-1">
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

                    {{-- [KOMENTAR INDO] Pesan "Tidak ditemukan" jika semua baris tersembunyi oleh search --}}
                    <div class="p-8 text-center" x-show="searchQuery.trim() !== '' && !adaHasil" style="display: none;">
                        <span class="material-symbols-outlined text-3xl text-slate-300 block mb-2">search_off</span>
                        <p class="text-xs text-slate-400 font-bold">Tidak ada pinjaman yang cocok dengan "<span x-text="searchQuery"></span>".</p>
                    </div>
                </div>
            @endif

        </div>{{-- [KOMENTAR INDO] Akhir wrapper Alpine.js pencarian --}}

    </div>
@endsection