{{--
    Dashboard Admin - Halaman Utama
    ===============================
    Menampilkan ringkasan data: metrics cards, antrean pengajuan,
    ringkasan penyimpanan, wawasan cepat, dan live chat hub.
    Data dinamis: $daftarPengajuan (dari AdminController)
--}}
@extends('layouts.admin')

@section('content')
{{-- Area konten dashboard dengan padding yang dirampingkan (p-6 menjadi p-4 md:p-6, space-y-6) --}}
<div class="p-4 md:p-6 space-y-6 max-w-7xl mx-auto">

    {{-- ============================================================ --}}
    {{-- SECTION 1: HERO METRICS (3 Kartu Bento Grid)                 --}}
    {{-- Menampilkan ringkasan angka penting di bagian atas dashboard  --}}
    {{-- Spacing margin-bottom dirampingkan dari mb-4 menjadi mb-3     --}}
    {{-- ============================================================ --}}
    <section>
        {{-- Header section: judul + waktu update --}}
        <div class="flex items-baseline justify-between mb-3">
            <h2 class="text-xl font-black text-primary tracking-tight">Ringkasan Dashboard</h2>
            <p class="text-xs text-on-primary-container font-medium">Admin: {{ Auth::user()->nama_lengkap }}</p>
        </div>

        {{-- Grid 3 kolom untuk kartu metrics dengan gap dirampingkan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- Kartu Metrics 1: Total Pinjaman Aktif --}}
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-[0_20px_40px_rgba(9,20,38,0.02)] flex flex-col justify-between border border-white">
                {{-- Baris atas: ikon + badge persentase --}}
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 bg-blue-50 text-secondary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                    </div>
                    {{-- Badge: total data dinamis --}}
                    <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-lg">Total</span>
                </div>
                {{-- Baris bawah: label + angka besar (dirampingkan mt-6 ke mt-4, text-3xl ke text-2xl) --}}
                <div class="mt-4">
                    <p class="text-[10px] font-bold text-on-primary-container uppercase tracking-widest">Total Pinjaman Aktif</p>
                    <h3 class="text-2xl font-black text-primary mt-0.5">{{ $daftarPengajuan->where('status', 'aktif')->count() }}</h3>
                </div>
            </div>

            {{-- Kartu Metrics 2: Total Pendapatan (Bulanan) --}}
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-[0_20px_40px_rgba(9,20,38,0.02)] flex flex-col justify-between border border-white">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 bg-primary-fixed text-primary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">payments</span>
                    </div>
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Bulanan</span>
                </div>
                <div class="mt-4">
                    @php
                        // Hitung total pendapatan bunga dari gadai aktif bulan ini
                        $totalPendapatan = $daftarPengajuan->where('status', 'aktif')->sum(function($item) {
                            return ($item->nominal_pinjaman * ($item->persentase_bunga ?? 10)) / 100;
                        });
                    @endphp
                    <p class="text-[10px] font-bold text-on-primary-container uppercase tracking-widest">Total Pendapatan (Bulanan)</p>
                    <h3 class="text-2xl font-black text-primary mt-0.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>

            {{-- Kartu Metrics 3: Pengajuan Tertunda (latar gelap/primary) --}}
            <div class="bg-primary p-4 rounded-xl shadow-[0_20px_40px_rgba(9,20,38,0.1)] flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 bg-white/10 text-white rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">pending_actions</span>
                    </div>
                    {{-- Badge prioritas tinggi --}}
                    <span class="text-[10px] font-bold text-white bg-white/20 px-2 py-0.5 rounded-lg">Prioritas Tinggi</span>
                </div>
                <div class="mt-4 text-white">
                    <p class="text-[10px] font-bold text-primary-fixed-dim uppercase tracking-widest">Pengajuan Tertunda</p>
                    <h3 class="text-2xl font-black mt-0.5">{{ $daftarPengajuan->where('status', 'menunggu')->count() }}</h3>
                </div>
            </div>

        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- SECTION 2: BODY DASHBOARD (Layout Asimetris 2:1)             --}}
    {{-- Kiri: Antrean Pengajuan | Kanan: Penyimpanan & Wawasan       --}}
    {{-- Gap grid dirampingkan menjadi gap-4                           --}}
    {{-- ============================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">

        {{-- ======================================================== --}}
        {{-- KOLOM KIRI: Antrean Pengajuan Baru (2/3 lebar)           --}}
        {{-- ======================================================== --}}
        <section class="lg:col-span-2 space-y-4">
            {{-- Header antrean + link lihat semua (diarahkan ke pinjaman aktif) --}}
            <div class="flex items-center justify-between">
                <h3 class="text-base font-black text-primary">Antrean Pengajuan Baru</h3>
                <a href="{{ route('admin.pinjaman') }}" class="text-xs font-bold text-secondary hover:underline">Lihat Semua Antrean</a>
            </div>

            {{-- Daftar item pengajuan --}}
            <div class="space-y-3">
                {{-- [KOMENTAR INDO] Menyaring agar barang berstatus 'lunas' tidak ditampilkan lagi --}}
                @forelse($daftarPengajuan->where('status', '!=', 'lunas') as $gadai)
                {{-- Item Pengajuan Individual: Padding dirampingkan (p-6 menjadi p-4), gap dirampingkan --}}
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-slate-50 flex items-center gap-4 hover:shadow-md transition-all">
                    {{-- Gambar agunan (thumbnail dirampingkan ke w-12 h-12) --}}
                    <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-slate-100">
                        <img alt="Agunan {{ $gadai->deskripsi_barang }}" class="w-full h-full object-cover" src="{{ asset('storage/' . $gadai->foto_barang_1) }}">
                    </div>

                    {{-- Info barang: nama, pemilik, kode booking, nominal --}}
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-primary truncate">{{ $gadai->deskripsi_barang }}</h4>
                        <div class="flex flex-wrap items-center gap-2 mt-0.5">
                            {{-- Nama pemilik --}}
                            <span class="text-[10px] font-semibold text-on-primary-container">User: {{ $gadai->pemilik->nama_lengkap }}</span>
                            <span class="w-0.5 h-0.5 bg-slate-300 rounded-full"></span>
                            {{-- Kode booking --}}
                            <span class="text-[9px] font-mono font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">#{{ $gadai->kode_booking }}</span>
                            {{-- Nominal pinjaman jika sudah ada --}}
                            @if($gadai->nominal_pinjaman)
                                <span class="w-0.5 h-0.5 bg-slate-300 rounded-full"></span>
                                <span class="text-[10px] font-semibold text-secondary">Estimasi: Rp {{ number_format($gadai->nominal_pinjaman, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aksi: Status + Kelola --}}
                    <div class="flex items-center gap-2 flex-shrink-0">
                        @php
                            // Konfigurasi warna dan label berdasarkan status gadai
                            $statusLabel = [
                                'menunggu'  => ['text' => 'PENDING', 'color' => 'bg-surface-container text-primary'],
                                'aktif'     => ['text' => 'AKTIF', 'color' => 'bg-blue-50 text-blue-600'],
                                'lunas'     => ['text' => 'LUNAS', 'color' => 'bg-green-50 text-green-600'],
                                'terlelang' => ['text' => 'LELANG', 'color' => 'bg-error-container text-on-error-container'],
                            ][$gadai->status] ?? ['text' => strtoupper($gadai->status), 'color' => 'bg-surface-container text-primary'];
                        @endphp

                        {{-- Badge status --}}
                        <span class="{{ $statusLabel['color'] }} px-2.5 py-1 font-bold text-[9px] rounded-lg">
                            {{ $statusLabel['text'] }}
                        </span>

                        {{-- Tombol Kelola: navigasi ke halaman detail --}}
                        <a href="{{ route('admin.detail', $gadai->id) }}" class="px-3 py-1.5 bg-secondary text-white font-bold text-[10px] rounded-lg shadow-sm hover:opacity-90 transition-opacity">
                            Kelola
                        </a>
                    </div>
                </div>
                @empty
                {{-- Tampilan kosong jika tidak ada pengajuan (dirampingkan p-16 menjadi p-8) --}}
                <div class="bg-surface-container-lowest p-8 rounded-xl border border-dashed border-slate-200 text-center">
                    <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="material-symbols-outlined text-slate-300 text-2xl">inventory_2</span>
                    </div>
                    <p class="text-slate-400 font-medium text-xs">Belum ada antrean pengajuan saat ini.</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- ======================================================== --}}
        {{-- KOLOM KANAN: Ringkasan Penyimpanan + Wawasan (1/3 lebar) --}}
        {{-- ======================================================== --}}
        <section class="space-y-4">

            {{-- Panel Ringkasan Penyimpanan: Padding dirampingkan dari p-6 ke p-4 --}}
            <div class="bg-surface-container-low p-4 rounded-xl border border-slate-200">
                {{-- Header: judul + persentase terisi --}}
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-bold text-slate-700">Utilitas Brankas</p>
                    @php
                        // Hitung persentase utilitas berdasarkan jumlah pengajuan
                        $totalKapasitas = 100;
                        $terisi = $daftarPengajuan->count();
                        $persentase = min(round(($terisi / max($totalKapasitas, 1)) * 100), 100);
                    @endphp
                    <span class="text-[10px] font-bold text-secondary">{{ $persentase }}% Terisi</span>
                </div>

                {{-- Progress bar visual --}}
                <div class="w-full h-1 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full bg-secondary" style="width: {{ $persentase }}%"></div>
                </div>

                {{-- Daftar kategori inventaris (fokus Elektronik) - Padding dirampingkan dan dihilangkan container besarnya --}}
                <div class="mt-3 space-y-2">
                    {{-- Kategori: Elektronik (satu-satunya kategori aktif) --}}
                    <div class="flex items-center gap-3">
                        <div class="w-1.5 h-1.5 bg-secondary rounded-full"></div>
                        <span class="text-xs font-semibold text-on-primary-container flex-1">Elektronik</span>
                        <span class="text-xs font-bold text-primary">{{ $daftarPengajuan->where('status', '!=', 'lunas')->count() }} item</span>
                    </div>
                </div>

                {{-- Tombol Kelola Inventaris: Diarahkan ke Halaman Barang Gadai --}}
                <a href="{{ route('admin.barang') }}" class="w-full mt-3 py-1.5 bg-white border border-slate-200 text-slate-700 rounded-lg text-[9px] font-bold hover:bg-slate-50 transition-colors flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-xs">inventory_2</span>
                    Kelola Inventaris
                </a>
            </div>

            {{-- Panel Wawasan Cepat (info insight singkat): Padding dirampingkan --}}
            <div class="p-3.5 bg-secondary-fixed text-on-secondary-fixed rounded-xl">
                <h4 class="text-[10px] font-bold mb-2 uppercase tracking-wide">Wawasan Cepat</h4>
                <ul class="space-y-1.5 text-[9px]">
                    {{-- Insight 1: Perpanjangan pinjaman --}}
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-[13px]">trending_up</span>
                        <p>Total pengajuan: <strong>{{ $daftarPengajuan->count() }}</strong></p>
                    </li>
                    {{-- Insight 2: Barang mendekati jatuh tempo --}}
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-[13px]">info</span>
                        <p><strong>{{ $daftarPengajuan->where('status', 'menunggu')->count() }}</strong> tertunda.</p>
                    </li>
                </ul>
            </div>

            {{-- Kartu Manajemen Sesi (Logout): Padding dirampingkan (p-12 menjadi p-5), rounded-2rem menjadi rounded-xl --}}
            <div class="bg-white rounded-xl p-5 text-center border border-slate-50 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-red-50 text-red-500 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-sm">account_circle</span>
                    </div>
                    <div class="text-left">
                        <h4 class="text-xs font-bold text-slate-900">Sesi Admin</h4>
                        <p class="text-[9px] text-slate-500">Aktif: {{ Auth::user()->nama_lengkap }}</p>
                    </div>
                </div>
                
                <p class="text-[10px] text-slate-600 leading-relaxed mb-4 text-left">
                    Anda sedang berada di sesi admin. Pastikan untuk selalu keluar setelah selesai bertugas untuk keamanan audit.
                </p>

                {{-- Tombol Logout Premium: Tinggi dirampingkan --}}
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-red-500 text-white rounded-lg text-[10px] font-bold hover:bg-red-600 transition-all flex items-center justify-center gap-1.5 shadow-md shadow-red-200">
                        <span class="material-symbols-outlined text-xs">logout</span>
                        KELUAR SISTEM
                    </button>
                </form>
            </div>
        </section>
    </div>

</div>
@endsection