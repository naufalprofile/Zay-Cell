@extends('layouts.app')

@section('content')
    <!-- Hero Section (Dirampingkan padding-nya lagi) -->
    <section class="pt-16 sm:pt-20 lg:pt-24 pb-6 sm:pb-8 lg:pb-10 px-4 sm:px-6 lg:px-8">
        <!-- Perbaikan: Mengecilkan lebar layout hero agar lebih proporsional -->
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <!-- Kolom kiri hero: animasi muncul dari bawah -->
            <div class="space-y-5 sm:space-y-6 lg:space-y-8">
                <!-- Badge: animasi muncul dari bawah, tanpa delay -->
                <div data-animate="fade-up"
                    class="inline-block px-3 py-1 sm:px-4 sm:py-1.5 bg-slate-200 text-slate-800 rounded-full text-xs sm:text-sm font-bold tracking-wide">
                    BERDIRI SEJAK 2015
                </div>
                <!-- Judul hero: ukuran lebih ramping -->
                <h1 data-animate="fade-up" data-delay="1"
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary leading-[1.1] tracking-tight">
                    Solusi Gadai <br /><span class="text-secondary tracking-tighter">Terpercaya</span>
                </h1>
                <!-- Deskripsi: ukuran lebih kecil -->
                <p data-animate="fade-up" data-delay="2"
                    class="text-xs sm:text-sm lg:text-base text-on-surface-variant max-w-lg font-body leading-relaxed">
                    Layanan gadai modern dengan proses transparan, aman, dan taksiran harga tinggi. Kami menjaga aset Anda
                    dengan standar keamanan perbankan.
                </p>
                <!-- Tombol CTA + avatar: animasi fade-up -->
                <div data-animate="fade-up" data-delay="3" class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4">
                    <a class="bg-secondary text-white px-6 py-3 sm:px-8 sm:py-4 rounded-xl font-bold flex items-center gap-2 shadow-lg hover:shadow-xl transition-all text-sm sm:text-base"
                        href="{{ route('user.gadai.buat') }}">
                        Mulai Ajukan Gadai
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    {{-- 
                        [KOMENTAR INDO] 
                        Bagian banner "1,000+ Klien Terpercaya" beserta avatar telah dihapus sesuai permintaan.
                    --}}
                </div>
            </div>
            <!-- Kolom kanan hero: gambar animasi muncul dari kanan -->
            <div class="relative" data-animate="fade-right" data-delay="2">
                <!-- Gambar hero: lurus tanpa rotasi, ukuran diperkecil -->
                <div
                    class="aspect-[4/3] sm:aspect-square rounded-2xl sm:rounded-3xl lg:rounded-[2.5rem] overflow-hidden shadow-xl sm:shadow-2xl bg-primary max-w-xs sm:max-w-sm lg:max-w-md mx-auto">
                    <img class="w-full h-full object-cover opacity-90"
                        src="{{ asset('home/welcome2.jpeg') }}"
                        loading="eager">
                </div>
                <!-- Kartu mengambang: tersembunyi di mobile kecil -->
                <!-- Kartu taksiran tinggi: animasi mengambang terus-menerus -->
                <div
                    class="hidden sm:block absolute -bottom-4 sm:-bottom-6 -left-3 sm:-left-6 bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl max-w-[200px] sm:max-w-[240px] border border-slate-50 animasi-mengambang">
                    <div class="flex items-center gap-3 mb-2">
                        <i class="bi bi-patch-check-fill text-secondary"></i>
                        <span class="font-bold text-primary">Taksiran Tinggi</span>
                    </div>
                    <p class="text-xs text-on-surface-variant">Kami memberikan nilai pinjaman maksimal untuk barang berharga
                        Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section (Dirampingkan padding-nya lagi) -->
    <section class="py-6 sm:py-10 lg:py-12 overflow-hidden" id="about">
        <!-- Perbaikan: Lebar layout tentang kami di-reduce sedikit -->
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 xl:gap-20 items-center">
                <!-- Grid foto: animasi muncul dari kiri -->
                {{-- 
                    [KOMENTAR INDO] 
                    Gambar Tentang Kami: hanya satu foto (welcome.jpeg) ditampilkan.
                    Grid dua kolom dihapus sesuai permintaan.
                --}}
                <div data-animate="fade-left" class="lg:w-1/2 relative">
                    <div class="lg:max-w-md mx-auto">
                        <div class="rounded-xl sm:rounded-2xl overflow-hidden h-48 sm:h-64 lg:h-80 bg-slate-100">
                            <img class="w-full h-full object-cover"
                                src="{{ asset('home/welcome.jpeg') }}"
                                loading="eager">
                        </div>
                    </div>
                </div>
                <!-- Teks about: animasi muncul dari kanan -->
                <div data-animate="fade-right" class="lg:w-1/2 space-y-4 sm:space-y-6 lg:space-y-8">
                    <p class="text-secondary font-black tracking-widest uppercase text-[10px] sm:text-xs font-headline">TENTANG ZAY CELL
                    </p>
                    <!-- Perbaikan: Ukuran judul di-kecilin sedikit -->
                    <h2
                        class="text-lg sm:text-xl lg:text-2xl xl:text-3xl font-black text-primary leading-tight font-headline">
                        Standar Profesionalisme di Setiap Transaksi</h2>
                    <!-- Perbaikan: Teks paragraf di-kecilin sedikit dan rata kiri-kanan (text-justify) -->
                    <p class="text-xs sm:text-sm lg:text-base text-on-surface-variant leading-relaxed font-body text-justify">
                        Zay Cell lahir dari kebutuhan akan layanan keuangan mikro yang bermartabat. Kami memahami bahwa
                        setiap barang yang Anda gadaikan memiliki nilai emosional dan materi yang tinggi.
                    </p>
                    <!-- Perbaikan: Teks paragraf di-kecilin sedikit dan rata kiri-kanan (text-justify) -->
                    <p class="text-[11px] sm:text-xs lg:text-sm text-on-surface-variant leading-relaxed font-body text-justify">
                        Oleh karena itu, kami menerapkan standar pengecekan yang ketat namun adil, didukung oleh tim
                        profesional yang ahli di bidang gadget dan elektronik. Keamanan penyimpanan barang Anda adalah
                        prioritas utama kami dengan pengawasan 24/7.
                    </p>
                    <div class="pt-4 sm:pt-6 border-t border-slate-100 grid grid-cols-2 gap-6 sm:gap-8">
                        <div>
                            <!-- Perbaikan: Ukuran angka statistik di-kecilin sedikit -->
                            <p class="text-xl sm:text-2xl font-black text-primary font-headline">100%</p>
                            <!-- Perbaikan: Label statistik di-kecilin sedikit -->
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Asuransi
                                Barang</p>
                        </div>
                        <div>
                            <!-- Perbaikan: Ukuran angka statistik di-kecilin sedikit -->
                            <p class="text-xl sm:text-2xl font-black text-primary font-headline">30mnt</p>
                            <!-- Perbaikan: Label statistik di-kecilin sedikit -->
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Proses Cepat
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Section (Dirampingkan padding-nya lagi) -->
    <section class="py-6 sm:py-10 lg:py-12 bg-surface-container-low" id="categories">
        <!-- Perbaikan: Lebar layout kategori barang di-reduce sedikit -->
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header kategori: animasi muncul dari bawah -->
            <div data-animate="fade-up"
                class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 sm:mb-12 lg:mb-16 gap-3">
                <div>
                    <p
                        class="text-secondary font-bold tracking-widest uppercase text-[10px] sm:text-xs mb-2 sm:mb-3 font-headline">
                        BARANG YANG
                        DITERIMA</p>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-primary tracking-tight">Kategori Barang
                    </h2>
                </div>
                <p class="text-on-surface-variant max-w-xs text-xs sm:text-sm">Berbagai macam barang elektronik dan aset
                    berharga dapat
                    Anda gadaikan dengan mudah.</p>
            </div>
            <!-- Grid: 2 kolom di mobile, 4 di desktop -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 tracking-tight">
                <!-- Smartphone: ukuran icon dan teks dikecilkan -->
                <div data-animate="scale-up" data-delay="1"
                    class="group bg-white p-3 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl transition-all hover:-translate-y-1 border border-slate-100 shadow-sm">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-slate-100 rounded-lg sm:rounded-xl flex items-center justify-center mb-2 sm:mb-4 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <i
                            class="bi bi-phone text-xl sm:text-2xl text-secondary group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm lg:text-base font-bold mb-1">Smartphone</h3>
                    <p class="text-[10px] sm:text-[11px] lg:text-xs text-on-surface-variant leading-snug">iPhone, Samsung,
                        Google Pixel, dan flagship lainnya.</p>
                </div>
                <!-- Laptop -->
                <div data-animate="scale-up" data-delay="2"
                    class="group bg-white p-3 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl transition-all hover:-translate-y-1 border border-slate-100 shadow-sm">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-slate-100 rounded-lg sm:rounded-xl flex items-center justify-center mb-2 sm:mb-4 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <i
                            class="bi bi-laptop text-xl sm:text-2xl text-secondary group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm lg:text-base font-bold mb-1">Laptop</h3>
                    <p class="text-[10px] sm:text-[11px] lg:text-xs text-on-surface-variant leading-snug">MacBook, ThinkPad,
                        Gaming Laptop, dan seri profesional.</p>
                </div>
                <!-- iPad -->
                <div data-animate="scale-up" data-delay="4"
                    class="group bg-white p-3 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl transition-all hover:-translate-y-1 border border-slate-100 shadow-sm">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-slate-100 rounded-lg sm:rounded-xl flex items-center justify-center mb-2 sm:mb-4 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <i
                            class="bi bi-tablet text-xl sm:text-2xl text-secondary group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm lg:text-base font-bold mb-1">Ipad</h3>
                    <p class="text-[10px] sm:text-[11px] lg:text-xs text-on-surface-variant leading-snug">iPad Pro, Air, Mini,
                        dan berbagai tablet Android lainnya.</p>
                </div>
            </div>

            <!-- ============================================================ -->
            <!-- INFO BUNGA & KETENTUAN (DROPDOWN/ACCORDION)                  -->
            <!-- Memberikan rincian biaya sewa modal (bunga) yang transparan   -->
            <!-- ============================================================ -->
            <div data-animate="fade-up" data-delay="5" class="mt-8 sm:mt-12 lg:mt-16 max-w-3xl mx-auto">
                <div class="bg-secondary/5 rounded-2xl sm:rounded-3xl p-1 border border-secondary/10">
                    <details class="group">
                        <summary class="flex justify-between items-center p-4 sm:p-6 cursor-pointer list-none">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 bg-secondary text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                                    <i class="bi bi-info-circle text-xl sm:text-2xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm sm:text-base lg:text-lg font-bold text-primary">Rincian Bunga &
                                        Ketentuan Barang</h4>
                                    <p class="text-[10px] sm:text-xs text-on-surface-variant font-medium">Klik untuk melihat
                                        detail persentase bunga dan jenis barang.</p>
                                </div>
                            </div>
                            <!-- Ikon panah yang berputar saat dibuka -->
                            <i
                                class="bi bi-chevron-down text-secondary transition-transform duration-300 group-open:rotate-180"></i>
                        </summary>

                        <div class="px-4 pb-6 sm:px-8 sm:pb-8 pt-2 animate-fadeIn">
                            <!-- Grid Info Bunga -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-4 sm:mb-6">
                                <div class="p-3 bg-white rounded-xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        1 Minggu</p>
                                    <p class="text-lg sm:text-xl lg:text-2xl font-black text-secondary">10%</p>
                                    <p class="text-[8px] sm:text-[9px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                                <div class="p-3 bg-white rounded-xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        2 Minggu</p>
                                    <p class="text-lg sm:text-xl lg:text-2xl font-black text-secondary">12%</p>
                                    <p class="text-[8px] sm:text-[9px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                                <div class="p-3 bg-white rounded-xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        1 Bulan</p>
                                    <p class="text-lg sm:text-xl lg:text-2xl font-black text-secondary">15%</p>
                                    <p class="text-[8px] sm:text-[9px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                            </div>

                            <!-- Info Ketentuan Barang -->
                            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-secondary/5 shadow-sm">
                                <div class="flex items-center gap-2 mb-3">
                                    <i
                                        class="bi bi-check-circle text-secondary text-lg sm:text-xl"></i>
                                    <span class="font-bold text-sm sm:text-base text-primary">Barang yang Dapat
                                        Digadaikan:</span>
                                </div>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4">
                                    <li
                                        class="flex items-center gap-2 text-[11px] sm:text-xs text-on-surface-variant font-medium">
                                        <div class="w-1.5 h-1.5 rounded-full bg-secondary/40"></div>
                                        Semua jenis Smartphone (iPhone & Android)
                                    </li>
                                    <li
                                        class="flex items-center gap-2 text-[11px] sm:text-xs text-on-surface-variant font-medium">
                                        <div class="w-1.5 h-1.5 rounded-full bg-secondary/40"></div>
                                        Semua jenis Laptop (MacBook & Windows)
                                    </li>
                                    <li
                                        class="flex items-center gap-2 text-[11px] sm:text-xs text-on-surface-variant font-medium">
                                        <div class="w-1.5 h-1.5 rounded-full bg-secondary/40"></div>
                                        Semua jenis iPad & Tablet
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <!-- Footer: padding dikurangi, responsif -->
    <footer class="bg-slate-50 w-full py-10 sm:py-14 lg:py-20 px-4 sm:px-6 lg:px-8 border-t border-slate-100">
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 lg:gap-12 max-w-7xl mx-auto">
            <!-- Kolom logo footer: animasi fade-up -->
            <div data-animate="fade-up" data-delay="1" class="space-y-4 sm:space-y-6 col-span-2 lg:col-span-1">
                <div class="font-headline font-black text-slate-900 text-2xl sm:text-3xl tracking-tighter">Zay Cell</div>
                <p class="text-slate-400 text-sm leading-relaxed font-body">
                    Layanan gadai modern dengan integritas tinggi. Solusi cepat untuk kebutuhan finansial Anda.
                </p>
                <div class="flex gap-4">
                    <div
                        class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-secondary transition-colors cursor-pointer border border-slate-100">
                        <i class="bi bi-globe text-sm"></i>
                    </div>
                    <div
                        class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-secondary transition-colors cursor-pointer border border-slate-100">
                        <i class="bi bi-share text-sm"></i>
                    </div>
                </div>
            </div>
            <!-- Kolom layanan footer: animasi fade-up, delay 2 -->
            <div data-animate="fade-up" data-delay="2">
                <h4 class="font-black text-primary mb-4 sm:mb-6 lg:mb-8 text-xs sm:text-sm uppercase tracking-widest">
                    Layanan</h4>
                <ul class="space-y-2.5 sm:space-y-4 font-body text-xs tracking-wide">
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Gadai Smartphone</a></li>
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Gadai Laptop</a></li>
                    <!-- Tukar Tambah dihapus sesuai permintaan -->
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Lelang Barang</a></li>
                </ul>
            </div>
            <!-- Kolom Informasi dihapus sesuai permintaan -->

            <!-- Kolom kontak footer: animasi fade-up, delay 4 -->
            <div data-animate="fade-up" data-delay="4">
                <h4 class="font-black text-primary mb-4 sm:mb-6 lg:mb-8 text-xs sm:text-sm uppercase tracking-widest">Kontak
                    Kami</h4>
                <ul class="space-y-2.5 sm:space-y-4 font-body text-xs tracking-wide">
                    <li class="flex items-center gap-3 text-slate-400">
                        <i class="bi bi-envelope text-sm text-secondary"></i>
                        hello@zaycell.id
                    </li>
                    <!-- Nomor telepon dihapus sesuai permintaan -->
                    <li class="flex items-center gap-3 text-slate-400">
                        <i class="bi bi-geo-alt text-sm text-secondary"></i>
                        Curug, Bogor
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-8 sm:mt-12 lg:mt-20 pt-6 sm:pt-8 border-t border-slate-100">
            <p class="text-slate-400 text-[10px] tracking-widest font-black uppercase text-center md:text-left">
                Â© 2026 Zay Cell Seluruh Hak Cipta Dilindungi
            </p>
        </div>
    </footer>
@endsection
