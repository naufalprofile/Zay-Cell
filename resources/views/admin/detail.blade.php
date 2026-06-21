@extends('layouts.admin')

@section('content')
    {{--
    Halaman Detail Pengajuan & Manajemen Zay Cell
    ==============================================
    Tempat admin melakukan verifikasi fisik, input finansial,
    monitoring jatuh tempo, dan eksekusi akhir (tebus/lelang).
    --}}

    {{-- Overlay Lightbox untuk zoom gambar (tersembunyi secara default) --}}
    <div id="lightboxOverlay"
        class="fixed inset-0 bg-black/80 z-[9999] hidden items-center justify-center cursor-zoom-out backdrop-blur-sm"
        onclick="closeLightbox()">
        {{-- Gambar yang akan di-zoom --}}
        <img id="lightboxImage" src="" alt="Zoom"
            class="max-w-[90vw] max-h-[90vh] object-contain rounded-2xl shadow-2xl transition-transform duration-300 scale-95"
            onclick="event.stopPropagation()">
        {{-- Tombol tutup (X) --}}
        <button onclick="closeLightbox()"
            class="absolute top-6 right-6 w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-full flex items-center justify-center transition-all">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <div class="p-4 space-y-4">

        {{-- Breadcrumb & Navigasi Balik --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-1.5 text-slate-500 hover:text-secondary transition-colors font-bold">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Kembali
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-extrabold tracking-tight text-sm">Detail #{{ $gadai->kode_booking }}</span>
            </div>

            {{-- Badge status warna sesuai kondisi jatuh tempo --}}
            @php
                // Tentukan warna dan label badge status
                $statusColor = 'bg-slate-100 text-slate-600';
                $statusLabel = $gadai->status;
                $remainingDays = 0;

                if ($gadai->status === 'aktif' && $gadai->tanggal_jatuh_tempo) {
                    // Hitung selisih hari dari sekarang ke jatuh tempo
                    $remainingDays = (int) round(now()->diffInDays($gadai->tanggal_jatuh_tempo, false));
                    if ($remainingDays > 2) {
                        $statusColor = 'bg-blue-100 text-blue-700';
                    } elseif ($remainingDays >= 0) {
                        $statusColor = 'bg-amber-100 text-amber-700 animate-pulse';
                    } else {
                        $statusColor = 'bg-red-100 text-red-700 font-black';
                    }
                }

                // Konversi nomor WA ke format internasional (62xxx)
                // Contoh: 089670395274 → 6289670395274
                $nomorWaMentah = $gadai->pemilik->nomor_wa ?? '';
                $nomorWaInternasional = $nomorWaMentah;
                if (str_starts_with($nomorWaMentah, '0')) {
                    // Ganti awalan '0' dengan kode negara '62' (Indonesia)
                    $nomorWaInternasional = '62' . substr($nomorWaMentah, 1);
                } elseif (str_starts_with($nomorWaMentah, '+62')) {
                    // Hapus tanda '+' jika sudah ada +62
                    $nomorWaInternasional = substr($nomorWaMentah, 1);
                }
                // Bersihkan karakter non-angka (spasi, strip, dll)
                $nomorWaInternasional = preg_replace('/[^0-9]/', '', $nomorWaInternasional);
            @endphp
            <div class="flex items-center gap-2">
                <span
                    class="{{ $statusColor }} px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm">
                    @if($gadai->status === 'aktif')
                        {{ $remainingDays < 0 ? 'WANPRESTASI' : ($remainingDays <= 2 ? 'MENDEKATI JATUH TEMPO' : 'AKTIF') }}
                    @else
                        {{ strtoupper($gadai->status) }}
                    @endif
                </span>
            </div>
        </div>

        {{-- Grid utama: 2/3 kiri (detail & finansial) + 1/3 kanan (monitoring & chat) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- ================================================================ --}}
            {{-- KOLOM KIRI & TENGAH: DETAIL BARANG & VERIFIKASI (2 kolom) --}}
            {{-- ================================================================ --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- FASE 1: Cek Fisik & Identitas Nasabah --}}
                <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-50">
                    {{-- Judul seksi (teks dibesarkan) --}}
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 bg-secondary/10 text-secondary rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">verified</span>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-primary">Fase 1: Cek Fisik & Identitas</h3>
                            <p class="text-[11px] text-slate-400 font-medium uppercase tracking-widest">Cocokkan barang asli
                                dengan foto sistem</p>
                        </div>
                    </div>

                    {{-- Grid: Foto Barang & Foto KTP --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Galeri Foto Barang (3 Foto) --}}
                        <div class="space-y-2">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Foto Agunan</p>

                            {{-- Foto Utama (klik untuk zoom via lightbox) --}}
                            <div class="aspect-video rounded-2xl overflow-hidden border-2 border-slate-50 bg-slate-100 group cursor-zoom-in"
                                onclick="openLightbox(document.getElementById('mainAdminImage').src)">
                                <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" id="mainAdminImage"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>

                            {{-- Thumbnail Foto --}}
                            <div class="grid grid-cols-3 gap-1.5">
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-secondary"
                                    onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_1) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" loading="lazy"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-secondary/30 transition"
                                    onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_2) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_2) }}" loading="lazy"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-secondary/30 transition"
                                    onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_3) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_3) }}" loading="lazy"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>

                            {{-- Deskripsi Barang --}}
                            <div class="bg-blue-50 p-3 rounded-xl">
                                <p class="text-xs font-bold text-secondary flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-sm">inventory</span>
                                    {{ $gadai->deskripsi_barang }}
                                </p>
                            </div>
                        </div>

                        {{-- Foto KTP & Info Nasabah --}}
                        <div class="space-y-2">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Identitas (KTP)</p>
                            {{-- Foto KTP (klik untuk zoom via lightbox) --}}
                            <div class="aspect-video rounded-2xl overflow-hidden border-2 border-slate-50 bg-slate-100 group cursor-zoom-in"
                                onclick="openLightbox(this.querySelector('img').src)">
                                <img src="{{ asset('storage/' . $gadai->foto_ktp) }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>
                            {{-- Info nasabah (nama & WA dibesarkan) --}}
                            <div class="bg-slate-900 p-3.5 rounded-xl text-white">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 bg-white/10 rounded-full flex items-center justify-center font-bold text-sm">
                                        {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</p>
                                        <p class="text-xs text-white/50">{{ $gadai->pemilik->nomor_wa ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- FASE 2: Input Finansial & Pencairan --}}
                <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-50">
                    {{-- Judul seksi (teks dibesarkan) --}}
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">account_balance</span>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-primary">Fase 2: Input Finansial & Pencairan</h3>
                            <p class="text-[11px] text-slate-400 font-medium uppercase tracking-widest">Penentuan nominal,
                                bunga, dan tenor otomatis</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.update', $gadai->id) }}" method="POST" class="space-y-4"
                        id="formFinansial">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- Input Nominal Pinjaman (label dibesarkan) --}}
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Nominal
                                    Pinjaman (Rp)</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-black text-sm">Rp</span>
                                    <input type="number" name="nominal_pinjaman" id="nominal_pinjaman"
                                        value="{{ round($gadai->nominal_pinjaman) }}" required
                                        class="w-full bg-slate-50 border-2 border-slate-50 focus:border-secondary focus:bg-white rounded-2xl pl-12 pr-4 py-3 text-base font-black text-primary transition-all outline-none"
                                        placeholder="2.500.000">
                                </div>
                            </div>

                            {{-- Pilih Tenor & Bunga (teks dibesarkan) --}}
                            <div class="space-y-2">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-[0.15em]">Pilih
                                    Tenor</label>
                                <div class="grid grid-cols-3 gap-2">
                                    {{-- Tombol 1 Minggu --}}
                                    <button type="button" onclick="setTenor(7, 10)"
                                        class="tenor-btn border-2 border-slate-50 bg-slate-50 py-3 rounded-xl flex flex-col items-center justify-center transition-all hover:border-secondary group">
                                        <span
                                            class="text-[11px] font-black text-slate-400 group-hover:text-secondary uppercase">1
                                            MG</span>
                                        <span class="text-sm font-black text-primary">10%</span>
                                    </button>
                                    {{-- Tombol 2 Minggu --}}
                                    <button type="button" onclick="setTenor(14, 12)"
                                        class="tenor-btn border-2 border-slate-50 bg-slate-50 py-3 rounded-xl flex flex-col items-center justify-center transition-all hover:border-secondary group">
                                        <span
                                            class="text-[11px] font-black text-slate-400 group-hover:text-secondary uppercase">2
                                            MG</span>
                                        <span class="text-sm font-black text-primary">12%</span>
                                    </button>
                                    {{-- Tombol 1 Bulan (default aktif) --}}
                                    <button type="button" onclick="setTenor(30, 15)"
                                        class="tenor-btn border-2 border-primary bg-primary text-white py-3 rounded-xl flex flex-col items-center justify-center transition-all shadow-xl shadow-primary/20">
                                        <span class="text-[11px] font-black text-slate-300 uppercase">1 BLN</span>
                                        <span class="text-sm font-black">15%</span>
                                    </button>
                                </div>
                                {{-- Hidden inputs untuk dikirim ke controller --}}
                                <input type="hidden" name="persentase_bunga" id="persentase_bunga"
                                    value="{{ $gadai->persentase_bunga ?? 15 }}">
                                <input type="hidden" name="tenor_hari" id="tenor_hari" value="30">
                            </div>
                        </div>

                        {{-- Summary Kalkulasi (Live Update via JS) --}}
                        <div
                            class="bg-slate-50/50 p-4 rounded-2xl border border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4 relative overflow-hidden">
                            {{-- Ikon dekoratif latar --}}
                            <div class="absolute right-0 top-0 opacity-5 -translate-y-1/2 translate-x-1/2">
                                <span class="material-symbols-outlined text-[8rem]">calculate</span>
                            </div>

                            {{-- Display Total Tebus & Jatuh Tempo --}}
                            <div class="space-y-2 relative z-10">
                                <div
                                    class="flex justify-between items-center bg-white/50 p-3 rounded-xl border border-white">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Total Tebus</span>
                                    <span class="text-lg font-black text-secondary" id="display_total_tebus">Rp 0</span>
                                </div>
                                <div
                                    class="flex justify-between items-center bg-white/50 p-3 rounded-xl border border-white">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Jatuh Tempo</span>
                                    <span class="text-sm font-black text-slate-900" id="display_jatuh_tempo">-</span>
                                </div>
                            </div>

                            {{-- Dropdown Status & Tombol Submit (label dibesarkan) --}}
                            <div class="flex flex-col justify-center gap-2 relative z-10">
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[11px] font-black text-slate-400 uppercase tracking-[0.15em] ml-1">Pilih
                                        Status Transaksi</label>
                                    <div class="relative group">
                                        <select name="status" id="status_select" onchange="updateAction()"
                                            class="w-full appearance-none bg-white border-2 border-slate-200 group-hover:border-secondary focus:border-secondary rounded-xl px-4 py-3 text-xs font-black text-primary focus:ring-4 focus:ring-secondary/10 transition-all outline-none pr-10 cursor-pointer shadow-sm">
                                            <option value="aktif" {{ $gadai->status == 'aktif' ? 'selected' : '' }}>CAIRKAN
                                                (Ubah ke Aktif)</option>
                                            <option value="lunas" {{ $gadai->status == 'lunas' ? 'selected' : '' }}>TEBUS
                                                (Ubah ke Lunas)</option>
                                            <option value="terlelang" {{ $gadai->status == 'terlelang' ? 'selected' : '' }}>
                                                LELANG (Ubah ke Terlelang)</option>
                                            <option value="menunggu" {{ $gadai->status == 'menunggu' ? 'selected' : '' }}>
                                                PENDING (Tunda)</option>
                                        </select>
                                        {{-- Ikon panah kustom --}}
                                        <div
                                            class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-secondary transition-colors">
                                            <span class="material-symbols-outlined text-sm">expand_more</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Proses Transaksi --}}
                                <button type="submit" id="submitBtn"
                                    class="w-full py-3.5 bg-gradient-to-br from-secondary to-secondary-container text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-xl shadow-secondary/20 hover:scale-[1.02] active:scale-95 transition-all">
                                    PROSES TRANSAKSI SEKARANG
                                </button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>

            {{-- ================================================================ --}}
            {{-- KOLOM KANAN: MONITORING & LIVE CHAT (1 kolom) --}}
            {{-- ================================================================ --}}
            <div class="space-y-4">

                {{-- Kartu Monitoring & Kirim Pengingat WA --}}
                <section class="bg-slate-900 rounded-2xl p-4 text-white relative overflow-hidden">
                    {{-- Ikon dekoratif latar --}}
                    <div class="absolute top-0 right-0 p-6 opacity-10">
                        <span class="material-symbols-outlined text-5xl">campaign</span>
                    </div>

                    {{-- Judul monitoring (teks dibesarkan sedikit) --}}
                    <h4 class="text-base font-bold mb-1">Fase Monitoring</h4>
                    <p class="text-[11px] text-white/50 font-medium uppercase tracking-widest mb-4">Security & Audit Control
                    </p>

                    <div class="space-y-3">
                        {{-- Kartu Kesehatan Kredit (TANPA buletan putih & TANPA bar biru) --}}
                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                            <div class="mb-2">
                                <span class="text-[11px] font-bold text-white/40 uppercase">Kesehatan Kredit</span>
                            </div>
                            <p class="text-base font-black tracking-tight">
                                @if($remainingDays < 0)
                                    Wanprestasi ({{ abs($remainingDays) }} hari)
                                @elseif($remainingDays <= 2)
                                    Segera Jatuh Tempo
                                @else
                                    Kredit Sehat
                                @endif
                            </p>
                        </div>

                        {{-- Tombol Kirim Pengingat via WhatsApp (format nomor sudah diperbaiki) --}}
                        <a href="https://api.whatsapp.com/send?phone={{ $nomorWaInternasional }}&text={{ urlencode('Halo ' . ($gadai->pemilik->nama_lengkap ?? 'Nasabah') . ', barang ' . $gadai->deskripsi_barang . ' Anda akan jatuh tempo pada ' . ($gadai->tanggal_jatuh_tempo ? $gadai->tanggal_jatuh_tempo->format('d/m/Y') : '-') . '. Silakan lakukan penebusan.') }}"
                            target="_blank"
                            class="w-full flex items-center justify-center gap-2 py-3 bg-emerald-500 text-white rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-xl shadow-emerald-900/20">
                            <span class="material-symbols-outlined text-sm">message</span>
                            Kirim Pengingat WA
                        </a>
                    </div>
                </section>

                {{-- Live Chat: Log Negosiasi / Arsip Chat (teks dibesarkan sedikit) --}}
                <section
                    class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-[380px]">
                    {{-- Header Chat --}}
                    <div class="p-3 border-b border-slate-50 flex items-center gap-2">
                        <div class="w-8 h-8 bg-secondary/10 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-secondary text-base">forum</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-black tracking-tight">Log Negosiasi</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Arsip Chat Permanen
                            </p>
                        </div>
                    </div>

                    {{-- Area Chat (scrollable) --}}
                    <div class="flex-1 overflow-y-auto p-3 space-y-3 bg-slate-50/30">
                        @forelse($riwayatPesan ?? [] as $pesan)
                            <div
                                class="flex flex-col {{ optional($pesan)->peran_pengirim === 'admin' ? 'items-end' : 'items-start' }}">
                                <span
                                    class="text-[9px] font-bold {{ optional($pesan)->peran_pengirim === 'admin' ? 'text-slate-400 mr-1' : 'text-blue-600 ml-1' }} mb-0.5 uppercase">
                                    {{ optional($pesan)->peran_pengirim === 'admin' ? 'Admin' : (optional($gadai->pemilik)->nama_lengkap ?? 'Nasabah') }}
                                </span>
                                <div
                                    class="max-w-[85%] {{ optional($pesan)->peran_pengirim === 'admin' ? 'bg-primary text-white rounded-tr-none' : 'bg-white text-slate-800 rounded-tl-none border border-slate-100' }} p-3 rounded-2xl shadow-sm">
                                    @if(optional($pesan)->file_gambar)
                                        {{-- Gambar di chat bisa diklik untuk zoom --}}
                                        <img src="{{ asset('storage/' . optional($pesan)->file_gambar) }}" loading="lazy"
                                            class="rounded-xl mb-2 max-w-[180px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition"
                                            onclick="openLightbox(this.src)">
                                    @endif
                                    @if(optional($pesan)->isi_pesan)
                                        <p class="text-xs leading-relaxed">{{ optional($pesan)->isi_pesan }}</p>
                                    @endif
                                    <p class="text-[8px] mt-1.5 opacity-50">
                                        {{ optional($pesan)->created_at ? optional($pesan)->created_at->format('H:i') : '' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            {{-- Tampilan kosong jika belum ada pesan --}}
                            <div class="flex flex-col items-center justify-center h-full text-center p-6">
                                <span class="material-symbols-outlined text-slate-200 text-3xl mb-1.5">chat_bubble</span>
                                <p class="text-xs text-slate-300 font-medium italic">Belum ada riwayat percakapan.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Input Kirim Pesan --}}
                    <div class="p-3 border-t border-slate-50">
                        <form action="{{ route('admin.pesan', $gadai->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="pesan" placeholder="Ketik balasan..." required
                                class="flex-1 bg-slate-50 border-none rounded-xl px-3 py-2.5 text-xs focus:ring-2 focus:ring-secondary transition-all outline-none">
                            <button type="submit"
                                class="w-9 h-9 bg-secondary text-white rounded-xl shadow-lg shadow-secondary/20 flex items-center justify-center hover:scale-105 active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-sm">send</span>
                            </button>
                        </form>
                    </div>
                </section>
            </div>

        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SCRIPTS: KALKULATOR OTOMATIS & LIGHTBOX --}}
    {{-- ============================================================ --}}
    <script>
        // ===== LIGHTBOX: Zoom gambar saat diklik =====

        /**
         * Membuka overlay lightbox dan menampilkan gambar yang diklik secara besar.
         * @param {string} src - URL gambar yang ingin di-zoom
         */
        function openLightbox(src) {
            const overlay = document.getElementById('lightboxOverlay');
            const img = document.getElementById('lightboxImage');
            img.src = src;
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            // Animasi zoom-in halus
            setTimeout(() => img.classList.replace('scale-95', 'scale-100'), 10);
        }

        /**
         * Menutup overlay lightbox dan mengosongkan sumber gambar.
         */
        function closeLightbox() {
            const overlay = document.getElementById('lightboxOverlay');
            const img = document.getElementById('lightboxImage');
            // Animasi zoom-out halus
            img.classList.replace('scale-100', 'scale-95');
            setTimeout(() => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                img.src = '';
            }, 200);
        }

        // Tutup lightbox dengan tombol Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLightbox();
        });

        // ===== GALERI: Ganti foto utama saat thumbnail diklik =====

        /**
         * Mengganti sumber foto utama admin dan memperbarui border aktif thumbnail.
         * @param {string} src - URL gambar thumbnail yang diklik
         * @param {HTMLElement} el - Elemen thumbnail yang diklik
         */
        function changeAdminImage(src, el) {
            document.getElementById('mainAdminImage').src = src;
            el.parentElement.querySelectorAll('div').forEach(div => {
                div.classList.remove('border-secondary');
                div.classList.add('border-transparent');
            });
            el.classList.remove('border-transparent');
            el.classList.add('border-secondary');
        }

        // ===== KALKULATOR: Logika bisnis tenor & tebus =====

        // Inisialisasi variabel awal dari data server
        let currentNominal = {{ round($gadai->nominal_pinjaman) }};
        let currentInterest = {{ $gadai->persentase_bunga ?? 15 }};
        let currentTenor = 30;

        /**
         * Mengatur tenor dan bunga berdasarkan tombol yang diklik,
         * lalu menghitung ulang total tebus dan jatuh tempo.
         */
        function setTenor(days, percent) {
            currentTenor = days;
            currentInterest = percent;

            // Update nilai hidden input
            document.getElementById('tenor_hari').value = days;
            document.getElementById('persentase_bunga').value = percent;

            // Reset semua tombol tenor ke tampilan default
            const buttons = document.querySelectorAll('.tenor-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-primary', 'text-white', 'shadow-xl', 'shadow-primary/20', 'border-primary');
                btn.classList.add('bg-slate-50', 'border-slate-50');
                const spanText = btn.querySelectorAll('span');
                spanText[0].classList.add('text-slate-400');
                spanText[0].classList.remove('text-slate-300');
                spanText[1].classList.add('text-primary');
            });

            // Highlight tombol yang diklik sebagai aktif
            const eventBtn = event.currentTarget;
            eventBtn.classList.remove('bg-slate-50', 'border-slate-50');
            eventBtn.classList.add('bg-primary', 'text-white', 'shadow-xl', 'shadow-primary/20', 'border-primary');
            const activeSpans = eventBtn.querySelectorAll('span');
            activeSpans[0].classList.remove('text-slate-400');
            activeSpans[0].classList.add('text-slate-300');
            activeSpans[1].classList.remove('text-primary');

            kalkulasi();
        }

        /**
         * Menghitung total tebus dan tanggal jatuh tempo secara real-time.
         */
        function kalkulasi() {
            const nominal = parseInt(document.getElementById('nominal_pinjaman').value) || 0;
            const bunga = currentInterest;
            const tenor = currentTenor;

            // Rumus: Total Tebus = Nominal + (Nominal × Bunga / 100)
            const totalTebus = nominal + (nominal * bunga / 100);

            // Hitung tanggal jatuh tempo
            const date = new Date();
            date.setDate(date.getDate() + tenor);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };

            // Tampilkan hasil ke layar
            document.getElementById('display_total_tebus').innerText = 'Rp ' + totalTebus.toLocaleString('id-ID');
            document.getElementById('display_jatuh_tempo').innerText = date.toLocaleDateString('id-ID', options);
        }

        /**
         * Memperbarui teks dan warna tombol submit berdasarkan status yang dipilih.
         */
        function updateAction() {
            const status = document.getElementById('status_select').value;
            const btn = document.getElementById('submitBtn');

            if (status === 'aktif') {
                btn.className = "w-full py-3.5 bg-gradient-to-br from-secondary to-secondary-container text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-xl shadow-secondary/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "CAIRKAN & AKTIFKAN PINJAMAN";
            } else if (status === 'lunas') {
                btn.className = "w-full py-3.5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-xl shadow-emerald-900/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "KONFIRMASI PENEBUSAN (LUNAS)";
            } else if (status === 'terlelang') {
                btn.className = "w-full py-3.5 bg-gradient-to-br from-red-600 to-red-700 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-xl shadow-red-900/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "PROSES BARANG LELANG";
            } else {
                btn.className = "w-full py-3.5 bg-slate-900 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-xl shadow-slate-100 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "SIMPAN PERUBAHAN STATUS";
            }
        }

        // Hitung ulang saat user mengetik nominal
        document.getElementById('nominal_pinjaman').addEventListener('input', kalkulasi);

        // Jalankan kalkulasi & update tombol saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', () => {
            kalkulasi();
            updateAction();
        });
    </script>

@endsection