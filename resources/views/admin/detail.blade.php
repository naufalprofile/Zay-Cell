@extends('layouts.admin')

@section('content')
    {{--
    Halaman Detail Pengajuan & Manajemen "Bulletproof" Zay Cell
    ==========================================================
    Ini adalah 'nyawa' dari sistem - tempat admin melakukan verifikasi fisik,
    input finansial, monitoring jatuh tempo, dan eksekusi akhir (tebus/lelang).
    --}}

    <div class="p-6 space-y-6">
        {{-- Breadcrumb & Navigasi Balik --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2 text-slate-500 hover:text-secondary transition-colors font-bold">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Kembali ke Dashboard
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900 font-extrabold tracking-tight">Detail Pengajuan
                    #{{ $gadai->kode_booking }}</span>
            </div>

            {{-- Status Monitoring Warna (Bulletproof Indicator) --}}
            @php
                $statusColor = 'bg-slate-100 text-slate-600';
                $statusLabel = $gadai->status;
                $remainingDays = 0;

                if ($gadai->status === 'aktif' && $gadai->tanggal_jatuh_tempo) {
                    $remainingDays = now()->diffInDays($gadai->tanggal_jatuh_tempo, false);
                    if ($remainingDays > 2) {
                        $statusColor = 'bg-blue-100 text-blue-700'; // Biru: Masih lama
                    } elseif ($remainingDays >= 0) {
                        $statusColor = 'bg-amber-100 text-amber-700 animate-pulse'; // Kuning: Sisa 2 hari
                    } else {
                        $statusColor = 'bg-red-100 text-red-700 font-black'; // Merah: Sudah lewat
                    }
                }
            @endphp
            <div class="flex items-center gap-3">
                <span
                    class="{{ $statusColor }} px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm">
                    @if($gadai->status === 'aktif')
                        STATUS:
                        {{ $remainingDays < 0 ? 'WANPRESTASI/LEWAT' : ($remainingDays <= 2 ? 'MENDEKATI JATUH TEMPO' : 'AKTIF') }}
                    @else
                        STATUS: {{ strtoupper($gadai->status) }}
                    @endif
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ======================================================== --}}
            {{-- KOLOM KIRI & TENGAH: DETAIL BARANG & VERIFIKASI (2/3) --}}
            {{-- ======================================================== --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- 1. FASE CEK FISIK: Foto Agunan vs KTP --}}
                <section class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-50">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined">verified</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-primary">Fase 1: Cek Fisik & Identitas</h3>
                            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">Cocokkan barang asli
                                dengan foto sistem
                            <p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Foto Barang (Galeri 3 Foto) --}}
                        <div class="space-y-3">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Foto Agunan (3 Foto Web Upload)</p>
                            
                            {{-- Foto Utama Admin --}}
                            <div class="aspect-video rounded-3xl overflow-hidden border-4 border-slate-50 bg-slate-100 group cursor-zoom-in">
                                <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" id="mainAdminImage"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>

                            {{-- Thumbnail Admin --}}
                            <div class="grid grid-cols-3 gap-2">
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-secondary" onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_1) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" class="w-full h-full object-cover">
                                </div>
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-secondary/30 transition" onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_2) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_2) }}" class="w-full h-full object-cover">
                                </div>
                                <div class="aspect-square rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-secondary/30 transition" onclick="changeAdminImage('{{ asset('storage/' . $gadai->foto_barang_3) }}', this)">
                                    <img src="{{ asset('storage/' . $gadai->foto_barang_3) }}" class="w-full h-full object-cover">
                                </div>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-2xl">
                                <p class="text-xs font-bold text-secondary flex items-center gap-2">
                                    <span class="material-symbols-outlined text-sm">inventory</span>
                                    Deskripsi: {{ $gadai->deskripsi_barang }}
                                </p>
                            </div>
                        </div>

                        <script>
                            function changeAdminImage(src, el) {
                                document.getElementById('mainAdminImage').src = src;
                                el.parentElement.querySelectorAll('div').forEach(div => {
                                    div.classList.remove('border-secondary');
                                    div.classList.add('border-transparent');
                                });
                                el.classList.remove('border-transparent');
                                el.classList.add('border-secondary');
                            }
                        </script>

                        {{-- Foto KTP --}}
                        <div class="space-y-3">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Identitas Nasabah
                                (KTP)</p>
                            <div
                                class="aspect-video rounded-3xl overflow-hidden border-4 border-slate-50 bg-slate-100 group cursor-zoom-in">
                                <img src="{{ asset('storage/' . $gadai->foto_ktp) }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="bg-slate-900 p-4 rounded-2xl text-white">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center font-bold text-xs">
                                        {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</p>
                                        <p class="text-[10px] text-white/50">{{ $gadai->pemilik->nomor_wa ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. FASE EKSEKUSI & INPUT FINANSIAL (Logika Inti) --}}
                <section class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-50">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined">account_balance</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-primary">Fase 2: Input Finansial & Pencairan</h3>
                            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">Penentuan nominal,
                                bunga, dan tenor otomatis
                            <p>
                        </div>
                    </div>

                    <form action="{{ route('admin.update', $gadai->id) }}" method="POST" class="space-y-8"
                        id="formFinansial">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Input Nominal Pinjaman --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Nominal
                                    Pinjaman Disepakati (Rp)</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-black text-sm">Rp</span>
                                    <input type="number" name="nominal_pinjaman" id="nominal_pinjaman"
                                        value="{{ round($gadai->nominal_pinjaman) }}" required
                                        class="w-full bg-slate-50 border-2 border-slate-50 focus:border-secondary focus:bg-white rounded-2xl pl-14 pr-6 py-4 text-lg font-black text-primary transition-all outline-none"
                                        placeholder="2.500.000">
                                </div>
                            </div>

                            {{-- Pilih Tenor & Bunga Otomatis --}}
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Pilih Tenor
                                    (Sistem Otomatis)</label>
                                <div class="grid grid-cols-3 gap-3">
                                    <button type="button" onclick="setTenor(7, 10)"
                                        class="tenor-btn border-2 border-slate-50 bg-slate-50 py-4 rounded-2xl flex flex-col items-center justify-center transition-all hover:border-secondary group">
                                        <span
                                            class="text-[10px] font-black text-slate-400 group-hover:text-secondary uppercase">1
                                            MG</span>
                                        <span class="text-sm font-black text-primary">10%</span>
                                    </button>
                                    <button type="button" onclick="setTenor(14, 12)"
                                        class="tenor-btn border-2 border-slate-50 bg-slate-50 py-4 rounded-2xl flex flex-col items-center justify-center transition-all hover:border-secondary group">
                                        <span
                                            class="text-[10px] font-black text-slate-400 group-hover:text-secondary uppercase">2
                                            MG</span>
                                        <span class="text-sm font-black text-primary">12%</span>
                                    </button>
                                    <button type="button" onclick="setTenor(30, 15)"
                                        class="tenor-btn border-2 border-primary bg-primary text-white py-4 rounded-2xl flex flex-col items-center justify-center transition-all shadow-xl shadow-primary/20">
                                        <span class="text-[10px] font-black text-slate-300 uppercase">1 BLN</span>
                                        <span class="text-sm font-black">15%</span>
                                    </button>
                                </div>
                                {{-- Hidden inputs untuk dikirim ke controller --}}
                                <input type="hidden" name="persentase_bunga" id="persentase_bunga"
                                    value="{{ $gadai->persentase_bunga ?? 15 }}">
                                <input type="hidden" name="tenor_hari" id="tenor_hari" value="30">
                            </div>
                        </div>

                        {{-- Summary Perhitungan (Live Update via JS) --}}
                        <div
                            class="bg-slate-50/50 p-6 rounded-[1.5rem] border border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-6 relative overflow-hidden">
                            <div class="absolute right-0 top-0 opacity-5 -translate-y-1/2 translate-x-1/2">
                                <span class="material-symbols-outlined text-[10rem]">calculate</span>
                            </div>

                            <div class="space-y-4 relative z-10">
                                <div
                                    class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Total Tebus</span>
                                    <span class="text-xl font-black text-secondary" id="display_total_tebus">Rp 0</span>
                                </div>
                                <div
                                    class="flex justify-between items-center bg-white/50 p-4 rounded-2xl border border-white">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Jatuh Tempo</span>
                                    <span class="text-sm font-black text-slate-900" id="display_jatuh_tempo">-</span>
                                </div>
                            </div>

                            <div class="flex flex-col justify-center gap-3 relative z-10">
                                {{-- Pilih Status Operasi --}}
                                <div class="relative group">
                                     <select name="status" id="status_select" onchange="updateAction()"
                                         class="w-full appearance-none bg-white border-2 border-blue-600 rounded-2xl px-6 py-4 text-sm font-black text-primary focus:ring-4 focus:ring-blue-100 transition-all outline-none pr-12 cursor-pointer shadow-sm">
                                         <option value="aktif" {{ $gadai->status == 'aktif' ? 'selected' : '' }}>CAIRKAN (Ubah ke Aktif)</option>
                                         <option value="lunas" {{ $gadai->status == 'lunas' ? 'selected' : '' }}>TEBUS (Ubah ke Lunas)</option>
                                         <option value="terlelang" {{ $gadai->status == 'terlelang' ? 'selected' : '' }}>LELANG (Ubah ke Terlelang)</option>
                                         <option value="menunggu" {{ $gadai->status == 'menunggu' ? 'selected' : '' }}>PENDING (Tunda)</option>
                                     </select>
                                     <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-blue-600">
                                         <span class="material-symbols-outlined font-bold">expand_more</span>
                                     </div>
                                 </div>

                                <button type="submit" id="submitBtn"
                                    class="w-full py-5 bg-gradient-to-br from-secondary to-secondary-container text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl shadow-secondary/20 hover:scale-[1.02] active:scale-95 transition-all">
                                    PROSES TRANSAKSI SEKARANG
                                </button>
                            </div>
                        </div>
                    </form>
                </section>
            </div>

            {{-- ======================================================== --}}
            {{-- KOLOM KANAN: MONITORING, WA REMINDER & CHAT (1/3) --}}
            {{-- ======================================================== --}}
            <div class="space-y-6">

                {{-- MONITORING & WA REMINDER --}}
                <section class="bg-slate-900 rounded-[2rem] p-6 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <span class="material-symbols-outlined text-6xl">campaign</span>
                    </div>

                    <h4 class="text-xl font-bold mb-2">Fase Monitoring</h4>
                    <p class="text-xs text-white/50 font-medium uppercase tracking-widest mb-8">Security & Audit Control</p>

                    <div class="space-y-6">
                        {{-- Status Card --}}
                        <div class="bg-white/5 rounded-2xl p-6 border border-white/10">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-bold text-white/40 uppercase">Kesehatan Kredit</span>
                                <div class="w-3 h-3 rounded-full {{ $statusColor }} shadow-[0_0_12px_currentColor]"></div>
                            </div>
                            <p class="text-lg font-black tracking-tight mb-1">
                                @if($remainingDays < 0)
                                    Wanprestasi ({{ abs($remainingDays) }} hari)
                                @elseif($remainingDays <= 2)
                                    Segera Jatuh Tempo
                                @else
                                    Kredit Sehat
                                @endif
                            </p>
                            <div class="w-full h-1.5 bg-white/10 rounded-full mt-4 overflow-hidden">
                                <div class="h-full bg-secondary w-[80%] rounded-full shadow-[0_0_10px_rgba(37,99,235,0.4)]">
                                </div>
                            </div>
                        </div>

                        {{-- Tombol WA Reminder --}}
                        <a href="https://wa.me/{{ $gadai->pemilik->nomor_wa }}?text=Halo%20{{ $gadai->pemilik->nama_lengkap }},%20barang%20{{ $gadai->deskripsi_barang }}%20Anda%20akan%20jatuh%20tempo%20pada%20{{ $gadai->tanggal_jatuh_tempo ? $gadai->tanggal_jatuh_tempo->format('d/m/Y') : '-' }}.%20Silakan%20lakukan%20penebusan."
                            target="_blank"
                            class="w-full flex items-center justify-center gap-3 py-4 bg-emerald-500 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-xl shadow-emerald-900/20">
                            <span class="material-symbols-outlined text-sm">message</span>
                            Kirim Pengingat WA
                        </a>
                    </div>
                </section>

                {{-- LIVE CHAT HUB (Detail) --}}
                <section
                    class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col h-[450px]">
                    <div class="p-6 border-b border-slate-50 flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-secondary text-xl">forum</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-black tracking-tight">Log Negosiasi</h4>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Arsip Chat Permanen
                                faham!!!!!</p>
                        </div>
                    </div>

                    {{-- Chat Area --}}
                    <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50/30">
                        @forelse($riwayatPesan ?? [] as $pesan)
                            <div
                                class="flex flex-col {{ optional($pesan)->peran_pengirim === 'admin' ? 'items-end' : 'items-start' }}">
                                <span class="text-[9px] font-bold {{ optional($pesan)->peran_pengirim === 'admin' ? 'text-slate-400 mr-1' : 'text-blue-600 ml-1' }} mb-1 uppercase">
                                    {{ optional($pesan)->peran_pengirim === 'admin' ? 'Admin (Saya)' : (optional($gadai->pemilik)->nama_lengkap ?? 'Nasabah') }}
                                </span>
                                <div
                                    class="max-w-[85%] {{ optional($pesan)->peran_pengirim === 'admin' ? 'bg-primary text-white rounded-tr-none' : 'bg-white text-slate-800 rounded-tl-none border border-slate-100' }} p-4 rounded-[1.5rem] shadow-sm">
                                    @if(optional($pesan)->file_gambar)
                                        <img src="{{ asset('storage/' . optional($pesan)->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">
                                    @endif
                                    @if(optional($pesan)->isi_pesan)
                                        <p class="text-xs leading-relaxed">{{ optional($pesan)->isi_pesan }}</p>
                                    @endif
                                    <p class="text-[8px] mt-2 opacity-50">
                                        {{ optional($pesan)->created_at ? optional($pesan)->created_at->format('H:i') : '' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center h-full text-center p-8">
                                <span class="material-symbols-outlined text-slate-200 text-4xl mb-2">chat_bubble</span>
                                <p class="text-xs text-slate-300 font-medium italic">Belum ada riwayat percakapan untuk
                                    transaksi ini. faham!!!!!</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Input Chat --}}
                    <div class="p-4 border-t border-slate-50">
                        <form action="{{ route('admin.pesan', $gadai->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="pesan" placeholder="Ketik balasan..." required
                                class="flex-1 bg-slate-50 border-none rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-secondary transition-all outline-none">
                            <button type="submit"
                                class="w-10 h-10 bg-secondary text-white rounded-xl shadow-lg shadow-secondary/20 flex items-center justify-center hover:scale-105 active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-sm">send</span>
                            </button>
                        </form>
                    </div>
                </section>
            </div>

        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SCRIPTS: KALKULATOR OTOMATIS (LOGIKA BUSINESS) --}}
    {{-- ============================================================ --}}
    <script>
        // Inisialisasi variabel awal
        let currentNominal = {{ round($gadai->nominal_pinjaman) }};
        let currentInterest = {{ $gadai->persentase_bunga ?? 15 }};
        let currentTenor = 30;

        /**
         * Mengatur tenor dan bunga, lalu menghitung ulang hasil
         */
        function setTenor(days, percent) {
            currentTenor = days;
            currentInterest = percent;

            // Update hidden inputs
            document.getElementById('tenor_hari').value = days;
            document.getElementById('persentase_bunga').value = percent;

            // Update visual active state (styling tombol)
            const buttons = document.querySelectorAll('.tenor-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-primary', 'text-white', 'shadow-xl', 'shadow-primary/20', 'border-primary');
                btn.classList.add('bg-slate-50', 'border-slate-50');
                const spanText = btn.querySelectorAll('span');
                spanText[0].classList.add('text-slate-400');
                spanText[0].classList.remove('text-slate-300');
                spanText[1].classList.add('text-primary');
            });

            // Highlight tombol yang diklik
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
         * Melakukan kalkulasi total tebus dan tanggal jatuh tempo
         */
        function kalkulasi() {
            const nominal = parseInt(document.getElementById('nominal_pinjaman').value) || 0;
            const bunga = currentInterest;
            const tenor = currentTenor;

            // Hitung total tebus: Nominal + (Nominal * Bunga / 100)
            const totalTebus = nominal + (nominal * bunga / 100);

            // Hitung tanggal jatuh tempo
            const date = new Date();
            date.setDate(date.getDate() + tenor);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };

            // update display
            document.getElementById('display_total_tebus').innerText = 'Rp ' + totalTebus.toLocaleString('id-ID');
            document.getElementById('display_jatuh_tempo').innerText = date.toLocaleDateString('id-ID', options);
        }

        /**
         * Mengatur warna dan teks tombol submit berdasarkan pilihan status
         */
        function updateAction() {
            const status = document.getElementById('status_select').value;
            const btn = document.getElementById('submitBtn');

            if (status === 'aktif') {
                btn.className = "w-full py-5 bg-gradient-to-br from-secondary to-secondary-container text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl shadow-secondary/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "CAIRKAN & AKTIFKAN PINJAMAN";
            } else if (status === 'lunas') {
                btn.className = "w-full py-5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl shadow-emerald-900/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "KONFIRMASI PENEBUSAN (LUNAS)";
            } else if (status === 'terlelang') {
                btn.className = "w-full py-5 bg-gradient-to-br from-red-600 to-red-700 text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl shadow-red-900/20 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "PROSES BARANG LELANG";
            } else {
                btn.className = "w-full py-5 bg-slate-900 text-white font-black text-sm uppercase tracking-widest rounded-2xl shadow-xl shadow-slate-100 hover:scale-[1.02] active:scale-95 transition-all";
                btn.innerText = "SIMPAN PERUBAHAN STATUS";
            }
        }

        // Jalankan kalkulasi saat nominal diinput
        document.getElementById('nominal_pinjaman').addEventListener('input', kalkulasi);

        // Jalankan kalkulasi pertama kali saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            kalkulasi();
            updateAction();
        });
    </script>

@endsection