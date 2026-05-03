@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <!-- Hero: padding lebih ramping, responsif di mobile -->
    <section class="pt-24 sm:pt-28 lg:pt-32 pb-10 sm:pb-14 lg:pb-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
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
                        href="#ajukan">
                        Mulai Ajukan Gadai
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                    <div class="flex items-center gap-3 px-2 py-2 sm:px-6 sm:py-4">
                        <div class="flex -space-x-2">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-white bg-slate-200 overflow-hidden">
                                <img class="w-full h-full rounded-full object-cover"
                                    src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=100&auto=format&fit=crop&q=60">
                            </div>
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-white bg-slate-200 overflow-hidden">
                                <img class="w-full h-full rounded-full object-cover"
                                    src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=100&auto=format&fit=crop&q=60">
                            </div>
                        </div>
                        <p class="text-xs sm:text-sm font-medium text-on-surface-variant">
                            <span class="text-primary font-bold">1,000+</span> Klien Terpercaya
                        </p>
                    </div>
                </div>
            </div>
            <!-- Kolom kanan hero: gambar animasi muncul dari kanan -->
            <div class="relative" data-animate="fade-right" data-delay="2">
                <!-- Gambar hero: lurus tanpa rotasi -->
                <div
                    class="aspect-[4/3] sm:aspect-square rounded-2xl sm:rounded-[2.5rem] lg:rounded-[3rem] overflow-hidden shadow-xl sm:shadow-2xl bg-primary max-w-sm mx-auto sm:max-w-none">
                    <img class="w-full h-full object-cover opacity-90"
                        src="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?q=80&w=1000&auto=format&fit=crop&q=75"
                        loading="eager">
                </div>
                <!-- Kartu mengambang: tersembunyi di mobile kecil -->
                <!-- Kartu taksiran tinggi: animasi mengambang terus-menerus -->
                <div
                    class="hidden sm:block absolute -bottom-4 sm:-bottom-6 -left-3 sm:-left-6 bg-white p-4 sm:p-6 rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl max-w-[200px] sm:max-w-[240px] border border-slate-50 animasi-mengambang">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-secondary"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                        <span class="font-bold text-primary">Taksiran Tinggi</span>
                    </div>
                    <p class="text-xs text-on-surface-variant">Kami memberikan nilai pinjaman maksimal untuk barang berharga
                        Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <!-- About: padding dikurangi -->
    <section class="py-12 sm:py-16 lg:py-20 overflow-hidden" id="about">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 xl:gap-20 items-center">
                <!-- Grid foto: animasi muncul dari kiri -->
                <div data-animate="fade-left" class="lg:w-1/2 relative">
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="space-y-3 sm:space-y-4 pt-6 sm:pt-8 lg:pt-12">
                            <div class="rounded-2xl sm:rounded-3xl overflow-hidden h-36 sm:h-48 lg:h-64 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                            <div class="rounded-2xl sm:rounded-3xl overflow-hidden h-24 sm:h-32 lg:h-40 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1542744173-8e7e5141b2b1?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                        </div>
                        <div class="space-y-3 sm:space-y-4">
                            <div class="rounded-2xl sm:rounded-3xl overflow-hidden h-24 sm:h-32 lg:h-40 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1554224155-1696413575b8?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                            <div class="rounded-2xl sm:rounded-3xl overflow-hidden h-36 sm:h-48 lg:h-64 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Teks about: animasi muncul dari kanan -->
                <div data-animate="fade-right" class="lg:w-1/2 space-y-4 sm:space-y-6 lg:space-y-8">
                    <p class="text-secondary font-black tracking-widest uppercase text-xs font-headline">TENTANG ZAY CELL
                    </p>
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-black text-primary leading-tight font-headline">
                        Standar
                        Profesionalisme di Setiap Transaksi</h2>
                    <p class="text-sm sm:text-base lg:text-lg text-on-surface-variant leading-relaxed font-body">
                        Zay Cell lahir dari kebutuhan akan layanan keuangan mikro yang bermartabat. Kami memahami bahwa
                        setiap barang yang Anda gadaikan memiliki nilai emosional dan materi yang tinggi.
                    </p>
                    <p class="text-xs sm:text-sm lg:text-base text-on-surface-variant leading-relaxed font-body">
                        Oleh karena itu, kami menerapkan standar pengecekan yang ketat namun adil, didukung oleh tim
                        profesional yang ahli di bidang gadget dan elektronik. Keamanan penyimpanan barang Anda adalah
                        prioritas utama kami dengan pengawasan 24/7.
                    </p>
                    <div class="pt-4 sm:pt-6 border-t border-slate-100 grid grid-cols-2 gap-6 sm:gap-8">
                        <div>
                            <p class="text-2xl sm:text-3xl font-black text-primary font-headline">100%</p>
                            <p class="text-sm text-slate-400 font-bold uppercase tracking-widest text-[10px]">Asuransi
                                Barang</p>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-black text-primary font-headline">30mnt</p>
                            <p class="text-sm text-slate-400 font-bold uppercase tracking-widest text-[10px]">Proses Cepat
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Section -->
    <!-- Kategori: padding dikurangi -->
    <section class="py-12 sm:py-16 lg:py-20 bg-surface-container-low" id="categories">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
                <!-- Smartphone: animasi scale-up, delay bertahap -->
                <div data-animate="scale-up" data-delay="1"
                    class="group bg-white p-4 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl transition-all hover:-translate-y-1 sm:hover:-translate-y-2 border border-slate-100 shadow-sm">
                    <div
                        class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-slate-100 rounded-xl sm:rounded-2xl flex items-center justify-center mb-3 sm:mb-4 lg:mb-6 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <span
                            class="material-symbols-outlined text-3xl text-secondary group-hover:text-white">smartphone</span>
                    </div>
                    <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-1 sm:mb-2">Smartphone</h3>
                    <p class="text-[11px] sm:text-xs lg:text-sm text-on-surface-variant leading-snug">iPhone, Samsung,
                        Google Pixel, dan flagship lainnya.</p>
                </div>
                <!-- Laptop: animasi scale-up, delay 2 -->
                <div data-animate="scale-up" data-delay="2"
                    class="group bg-white p-8 rounded-3xl transition-all hover:-translate-y-2 border border-slate-100 shadow-sm">
                    <div
                        class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mb-6 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <span
                            class="material-symbols-outlined text-3xl text-secondary group-hover:text-white">laptop_mac</span>
                    </div>
                    <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-1 sm:mb-2">Laptop</h3>
                    <p class="text-[11px] sm:text-xs lg:text-sm text-on-surface-variant leading-snug">MacBook, ThinkPad,
                        Gaming Laptop, dan seri profesional.</p>
                </div>
                <!-- iPad: kategori baru menggantikan barang mewah -->
                <div data-animate="scale-up" data-delay="4"
                    class="group bg-white p-4 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl transition-all hover:-translate-y-1 sm:hover:-translate-y-2 border border-slate-100 shadow-sm">
                    <div
                        class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-slate-100 rounded-xl sm:rounded-2xl flex items-center justify-center mb-3 sm:mb-4 lg:mb-6 text-primary group-hover:bg-secondary group-hover:text-white transition-colors">
                        <span
                            class="material-symbols-outlined text-3xl text-secondary group-hover:text-white">tablet_mac</span>
                    </div>
                    <h3 class="text-sm sm:text-base lg:text-xl font-bold mb-1 sm:mb-2">Ipad</h3>
                    <p class="text-[11px] sm:text-xs lg:text-sm text-on-surface-variant leading-snug">iPad Pro, Air, Mini,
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
                                    <span class="material-symbols-outlined text-xl sm:text-2xl">info</span>
                                </div>
                                <div>
                                    <h4 class="text-sm sm:text-base lg:text-lg font-bold text-primary">Rincian Bunga &
                                        Ketentuan Barang</h4>
                                    <p class="text-[10px] sm:text-xs text-on-surface-variant font-medium">Klik untuk melihat
                                        detail persentase bunga dan jenis barang.</p>
                                </div>
                            </div>
                            <!-- Ikon panah yang berputar saat dibuka -->
                            <span
                                class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>

                        <div class="px-4 pb-6 sm:px-8 sm:pb-8 pt-2 animate-fadeIn">
                            <!-- Grid Info Bunga -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 sm:mb-8">
                                <div class="p-4 bg-white rounded-2xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        1 Minggu</p>
                                    <p class="text-2xl sm:text-3xl font-black text-secondary">10%</p>
                                    <p class="text-[9px] sm:text-[10px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                                <div class="p-4 bg-white rounded-2xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        2 Minggu</p>
                                    <p class="text-2xl sm:text-3xl font-black text-secondary">12%</p>
                                    <p class="text-[9px] sm:text-[10px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                                <div class="p-4 bg-white rounded-2xl border border-secondary/5 shadow-sm text-center">
                                    <p
                                        class="text-[10px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">
                                        1 Bulan</p>
                                    <p class="text-2xl sm:text-3xl font-black text-secondary">15%</p>
                                    <p class="text-[9px] sm:text-[10px] font-medium text-slate-400 mt-1">Bunga Flat</p>
                                </div>
                            </div>

                            <!-- Info Ketentuan Barang -->
                            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-secondary/5 shadow-sm">
                                <div class="flex items-center gap-2 mb-3">
                                    <span
                                        class="material-symbols-outlined text-secondary text-lg sm:text-xl">check_circle</span>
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

    <!-- ============================================================ -->
    <!-- FORM AJUKAN GADAI                                            -->
    <!-- Kiri: Alur/Flow langkah pengajuan gadai                      -->
    <!-- Kanan: Form input data + upload foto                         -->
    <!-- Fitur: kompresi gambar otomatis, validasi KTP client-side     -->
    <!-- ============================================================ -->
    <section class="py-12 sm:py-16 lg:py-20" id="ajukan">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-primary rounded-2xl sm:rounded-[2rem] lg:rounded-[3rem] overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-xl sm:shadow-2xl">

                <!-- ================================================ -->
                <!-- KOLOM KIRI: Alur/Flow Pengajuan Gadai             -->
                <!-- Menjelaskan langkah-langkah yang harus dilakukan   -->
                <!-- ================================================ -->
                <div data-animate="fade-left" class="p-6 sm:p-10 lg:p-14 space-y-5 sm:space-y-6 bg-primary text-white">
                    <!-- Judul section -->
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold leading-tight">Alur Pengajuan Gadai</h2>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Ikuti langkah-langkah berikut untuk mengajukan gadai. Proses mudah & transparan.
                    </p>

                    <!-- Daftar langkah-langkah pengajuan -->
                    <div class="space-y-4 sm:space-y-5">

                        <!-- Langkah 1: Isi data diri -->
                        <div class="flex items-start gap-3">
                            <!-- Nomor langkah dalam lingkaran -->
                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-secondary flex items-center justify-center shrink-0 text-xs font-black">
                                1</div>
                            <div>
                                <p class="font-bold text-sm sm:text-base">Isi Data Diri</p>
                                <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">Masukkan <strong>nama
                                        lengkap</strong>, <strong>alamat</strong>, dan <strong>nomor WhatsApp</strong> aktif
                                    Anda.</p>
                            </div>
                        </div>

                        <!-- Langkah 2: Upload KTP asli -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-secondary flex items-center justify-center shrink-0 text-xs font-black">
                                2</div>
                            <div>
                                <p class="font-bold text-sm sm:text-base">Upload Foto KTP Asli</p>
                                <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">Wajib foto <strong>KTP
                                        asli</strong>. Upload selain KTP akan <strong>ditolak otomatis</strong> oleh sistem.
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 3: Upload 3 foto barang -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-secondary flex items-center justify-center shrink-0 text-xs font-black">
                                3</div>
                            <div>
                                <p class="font-bold text-sm sm:text-base">Upload 3 Foto Barang</p>
                                <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">Wajib upload <strong>3
                                        foto</strong>: dari <strong>depan</strong>, <strong>samping</strong>, dan
                                    <strong>belakang</strong>. Foto Barang yang ingin di gadaikan harus sesuai.
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 4: Isi deskripsi -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-secondary flex items-center justify-center shrink-0 text-xs font-black">
                                4</div>
                            <div>
                                <p class="font-bold text-sm sm:text-base">Isi Deskripsi Barang</p>
                                <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">Tuliskan
                                    <strong>spesifikasi lengkap</strong> barang sesuai foto yang di-upload (merk, tipe,
                                    kondisi, kelengkapan).
                                </p>
                            </div>
                        </div>

                        <!-- Langkah 5: Kirim & pantau progress -->
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-secondary flex items-center justify-center shrink-0 text-xs font-black">
                                5</div>
                            <div>
                                <p class="font-bold text-sm sm:text-base">Kirim & Pantau Progress</p>
                                <p class="text-[11px] sm:text-xs text-slate-400 leading-relaxed">Setelah pengajuan terkirim,
                                    Anda bisa <strong>pantau progress</strong> dan <strong>live chat</strong> di Dashboard.
                                    Login pakai <strong>Nama Lengkap</strong> sebagai username, password 6 digit pertama pin
                                    NIK KTP
                                    anda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info keamanan di bagian bawah -->
                    <div class="pt-4 border-t border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-green-400 text-base"
                                style="font-variation-settings: 'FILL' 1;">verified_user</span>
                            <p class="text-[10px] sm:text-xs text-slate-400">Data Anda terenkripsi & dilindungi standar
                                keamanan perbankan.</p>
                        </div>
                    </div>
                </div>

                <!-- ================================================ -->
                <!-- KOLOM KANAN: Form Input Pengajuan Gadai           -->
                <!-- Field: Nama, Alamat, No WA, Deskripsi,            -->
                <!--         Foto KTP (validasi), 3 Foto Barang (wajib)-->
                <!-- ================================================ -->
                <div data-animate="fade-right" class="p-6 sm:p-10 lg:p-14 bg-white">
                    <!-- Form menggunakan Magic Registration (rute gadai.simpan) -->
                    <form id="formGadai" action="{{ route('gadai.simpan') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-5 sm:space-y-6">
                        @csrf

                        <!-- Baris 1: Nama Lengkap & Nomor WhatsApp -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                    class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                    placeholder="John Doe" required>
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Nomor
                                    WhatsApp</label>
                                <input type="tel" name="nomor_wa"
                                    class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                    placeholder="0812xxxx" required>
                            </div>
                        </div>

                        <!-- Baris Tambahan: NIK KTP (Digunakan sebagai Password) -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">NIK
                                KTP (16 Digit)</label>
                            <input type="text" name="nik"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="3201xxxxxxxxxxxx" minlength="16" maxlength="16" required>
                            <p class="text-[9px] text-slate-400 font-medium">*6 digit pertama NIK Anda akan digunakan
                                sebagai Password login.</p>
                        </div>

                        <!-- Baris 2: Alamat Lengkap -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Alamat
                                Lengkap</label>
                            <input type="text" name="alamat"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="Jl. Contoh No. 123, Kota, Provinsi" required>
                        </div>

                        <!-- Baris 3: Deskripsi Barang & Kelengkapan -->
                        <div class="space-y-1.5">
                            <label
                                class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Deskripsi
                                Barang & Kelengkapan</label>
                            <textarea name="deskripsi"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="Contoh: iPhone 14 Pro 256GB, Fullset, Body Mulus 98%, Charger + Box" rows="6"
                                required></textarea>
                        </div>

                        <!-- Baris 4: Upload Foto KTP -->
                        <div class="space-y-3">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Foto
                                KTP (Wajib Asli)</label>

                            <!-- Area upload KTP dengan validasi -->
                            <div id="ktpArea"
                                class="group relative bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl p-3 sm:p-4 transition-all hover:border-secondary/40">
                                <div class="flex items-center gap-3">
                                    <!-- Ikon KTP -->
                                    <div
                                        class="w-9 h-9 bg-white rounded-lg flex items-center justify-center border border-slate-100 shrink-0">
                                        <span class="material-symbols-outlined text-slate-400 text-xl">badge</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <!-- Nama file yang dipilih akan muncul di sini -->
                                        <p id="ktpNamaFile" class="text-xs sm:text-sm font-bold text-slate-800">Foto KTP</p>
                                        <p id="ktpStatus" class="text-[10px] text-slate-400 font-medium">Hanya terima foto
                                            KTP asli, selain itu ditolak</p>
                                    </div>
                                    <!-- Input file tersembunyi untuk KTP -->
                                    <input type="file" name="foto_ktp" accept="image/*" class="hidden" id="ktp_input"
                                        required>
                                    <button type="button" onclick="document.getElementById('ktp_input').click()"
                                        class="bg-white px-3 py-1.5 rounded-lg text-[10px] font-black shadow-sm border border-slate-100 hover:bg-slate-50 transition-colors uppercase tracking-wider shrink-0">Pilih</button>
                                </div>
                            </div>
                        </div>

                        <!-- Baris 5: Upload 3 Foto Barang (WAJIB SEMUA) -->
                        <div class="space-y-2">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Foto
                                Barang (Wajib 3 Foto)</label>
                            <p class="text-[10px] text-slate-400">Foto dari depan, samping, dan belakang, wajib sesuai
                                dengan barang yang ingin di gadaikan.</p>

                            <!-- Grid 3 kotak upload foto barang -->
                            <div class="grid grid-cols-3 gap-2 sm:gap-3">

                                <!-- Foto 1: Depan (WAJIB) -->
                                <div onclick="document.getElementById('barang1').click()" id="kotakBarang1"
                                    class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center gap-0.5 cursor-pointer hover:bg-slate-100 hover:border-secondary/30 transition-colors">
                                    <span id="ikonBarang1"
                                        class="material-symbols-outlined text-slate-300 text-xl sm:text-2xl">add_a_photo</span>
                                    <span id="labelBarang1"
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400">Depan</span>
                                    <!-- Input file tersembunyi, dikompres otomatis via JS -->
                                    <input type="file" name="foto_barang_1" accept="image/*" id="barang1" class="hidden"
                                        required>
                                </div>

                                <!-- Foto 2: Samping (WAJIB) -->
                                <div onclick="document.getElementById('barang2').click()" id="kotakBarang2"
                                    class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center gap-0.5 cursor-pointer hover:bg-slate-100 hover:border-secondary/30 transition-colors">
                                    <span id="ikonBarang2"
                                        class="material-symbols-outlined text-slate-300 text-xl sm:text-2xl">add_a_photo</span>
                                    <span id="labelBarang2"
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400">Samping</span>
                                    <input type="file" name="foto_barang_2" accept="image/*" id="barang2" class="hidden"
                                        required>
                                </div>

                                <!-- Foto 3: Belakang (WAJIB) -->
                                <div onclick="document.getElementById('barang3').click()" id="kotakBarang3"
                                    class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center gap-0.5 cursor-pointer hover:bg-slate-100 hover:border-secondary/30 transition-colors">
                                    <span id="ikonBarang3"
                                        class="material-symbols-outlined text-slate-300 text-xl sm:text-2xl">add_a_photo</span>
                                    <span id="labelBarang3"
                                        class="text-[9px] sm:text-[10px] font-bold text-slate-400">Belakang</span>
                                    <input type="file" name="foto_barang_3" accept="image/*" id="barang3" class="hidden"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol submit pengajuan -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-secondary to-secondary-container text-white py-3.5 sm:py-4 rounded-2xl font-black text-sm sm:text-base shadow-xl shadow-blue-100 hover:opacity-95 transition-all uppercase tracking-tighter font-headline">
                            Kirim Pengajuan Gadai
                        </button>
                    </form>

                    <!-- INFO SUKSES PERSISTEN (Muncul setelah submit berhasil) -->
                    @if (session('gadai_sukses_info'))
                        <div class="mt-8 p-6 bg-blue-50 border border-blue-100 rounded-3xl shadow-sm animate-fade-in">
                            <div class="flex items-center gap-4 mb-6">
                                <div
                                    class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                                    <span class="material-symbols-outlined text-2xl">verified</span>
                                </div>
                                <div>
                                    <h3 class="font-black text-slate-900 text-lg">Pengajuan Berhasil!</h3>
                                    <p class="text-xs text-slate-500">Kredensial login Anda telah dibuat otomatis.</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <!-- Kode Booking -->
                                <div
                                    class="flex justify-between items-center p-4 bg-white rounded-2xl border border-blue-100/50">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Booking</span>
                                    <span
                                        class="font-black text-blue-600 tracking-tighter">{{ session('gadai_sukses_info')['booking'] }}</span>
                                </div>
                                <!-- Username -->
                                <div
                                    class="flex justify-between items-center p-4 bg-white rounded-2xl border border-blue-100/50">
                                    <span
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Username</span>
                                    <span class="font-bold text-slate-800">{{ session('gadai_sukses_info')['nama'] }}</span>
                                </div>
                                <!-- Password -->
                                <div
                                    class="flex justify-between items-center p-4 bg-white rounded-2xl border border-blue-100/50">
                                    <span
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Password</span>
                                    <span class="font-bold text-slate-800">{{ session('gadai_sukses_info')['password'] }}</span>
                                </div>
                            </div>

                            <div class="mt-6 flex flex-col gap-3">
                                <a href="{{ route('admin.login') }}"
                                    class="w-full py-3 bg-slate-900 text-white text-center rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                                    Masuk ke Dashboard
                                </a>
                                <p class="text-[9px] text-slate-400 text-center leading-relaxed">
                                    *Gunakan Nama Lengkap dan 6 Digit Terakhir NIK Anda untuk login. <br>
                                    Simpan kredensial ini baik-baik.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- SCRIPT: Kompresi Gambar & Validasi KTP                       -->
    <!-- Script ini khusus untuk halaman form pengajuan gadai          -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // === FUNGSI KOMPRESI GAMBAR ===
            // Mengubah ukuran gambar yang besar menjadi lebih kecil (< 200KB)
            // menggunakan Canvas API. Ini membuat upload lebih cepat & hemat storage.
            // Parameter:
            //   - fileAsli: objek File dari input
            //   - ukuranMaksKB: batas ukuran maksimal dalam KB (default: 200KB)
            // Return: Promise yang menghasilkan file baru yang sudah dikompres
            function kompresGambar(fileAsli, ukuranMaksKB = 200) {
                return new Promise(function (selesai) {
                    // Jika file sudah kecil, langsung kembalikan tanpa kompres
                    if (fileAsli.size <= ukuranMaksKB * 1024) {
                        selesai(fileAsli);
                        return;
                    }

                    // Baca file sebagai URL data menggunakan FileReader
                    const pembaca = new FileReader();
                    pembaca.onload = function (event) {
                        const gambar = new Image();
                        gambar.onload = function () {
                            // Buat canvas untuk menggambar ulang gambar
                            const kanvas = document.createElement('canvas');

                            // Hitung ukuran baru: maksimal 1200px lebar/tinggi
                            // agar resolusi tetap bagus tapi ukuran file kecil
                            const lebarMaks = 1200;
                            const tinggiMaks = 1200;
                            let lebarBaru = gambar.width;
                            let tinggiBaru = gambar.height;

                            // Resize proporsional jika lebih besar dari batas
                            if (lebarBaru > lebarMaks) {
                                tinggiBaru = Math.round(tinggiBaru * lebarMaks / lebarBaru);
                                lebarBaru = lebarMaks;
                            }
                            if (tinggiBaru > tinggiMaks) {
                                lebarBaru = Math.round(lebarBaru * tinggiMaks / tinggiBaru);
                                tinggiBaru = tinggiMaks;
                            }

                            // Atur ukuran canvas dan gambar ulang
                            kanvas.width = lebarBaru;
                            kanvas.height = tinggiBaru;
                            const konteks = kanvas.getContext('2d');
                            konteks.drawImage(gambar, 0, 0, lebarBaru, tinggiBaru);

                            // Konversi ke JPEG dengan kualitas 0.6 (60%)
                            // Ini menghasilkan file sekitar 100-200KB
                            kanvas.toBlob(function (blob) {
                                // Buat file baru dari blob hasil kompres
                                const fileKompres = new File([blob], fileAsli.name, {
                                    type: 'image/jpeg',
                                    lastModified: Date.now()
                                });
                                selesai(fileKompres);
                            }, 'image/jpeg', 0.6);
                        };
                        gambar.src = event.target.result;
                    };
                    pembaca.readAsDataURL(fileAsli);
                });
            }


            // === FUNGSI GANTI FILE INPUT DENGAN FILE TERKOMPRES ===
            // Karena input[type=file] tidak bisa diubah langsung,
            // kita buat input baru dengan file hasil kompres menggunakan DataTransfer API
            function gantiFileInput(inputElement, fileKompres) {
                const dt = new DataTransfer();
                dt.items.add(fileKompres);
                inputElement.files = dt.files;
            }


            // === FUNGSI UPDATE TAMPILAN KOTAK UPLOAD SETELAH FILE DIPILIH ===
            // Mengubah tampilan kotak upload: ikon berubah hijau, label berubah "✓ Terpilih"
            function updateTampilanKotak(nomorBarang) {
                const ikon = document.getElementById('ikonBarang' + nomorBarang);
                const label = document.getElementById('labelBarang' + nomorBarang);
                const kotak = document.getElementById('kotakBarang' + nomorBarang);

                if (ikon && label && kotak) {
                    // Ubah ikon menjadi centang hijau
                    ikon.textContent = 'check_circle';
                    ikon.className = 'material-symbols-outlined text-green-500 text-xl sm:text-2xl';
                    ikon.style.fontVariationSettings = "'FILL' 1";

                    // Ubah label menjadi "✓ Terpilih"
                    label.textContent = '✓ Terpilih';
                    label.className = 'text-[9px] sm:text-[10px] font-bold text-green-500';

                    // Ubah border kotak menjadi hijau solid
                    kotak.className = kotak.className
                        .replace('border-dashed', 'border-solid')
                        .replace('border-slate-200', 'border-green-300')
                        + ' bg-green-50/50';
                }
            }


            // === EVENT LISTENER: INPUT FOTO BARANG 1 (DEPAN) ===
            document.getElementById('barang1').addEventListener('change', async function () {
                if (this.files[0]) {
                    // Kompres gambar lalu ganti file input
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(1);
                }
            });

            // === EVENT LISTENER: INPUT FOTO BARANG 2 (SAMPING) ===
            document.getElementById('barang2').addEventListener('change', async function () {
                if (this.files[0]) {
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(2);
                }
            });

            // === EVENT LISTENER: INPUT FOTO BARANG 3 (BELAKANG) ===
            document.getElementById('barang3').addEventListener('change', async function () {
                if (this.files[0]) {
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(3);
                }
            });


            // === EVENT LISTENER: INPUT FOTO KTP (DENGAN VALIDASI) ===
            // Validasi sederhana: cek apakah file yang di-upload adalah gambar.
            // Jika bukan gambar, tampilkan peringatan dan tolak file.
            document.getElementById('ktp_input').addEventListener('change', async function () {
                const file = this.files[0];
                if (!file) return;

                const namaFile = document.getElementById('ktpNamaFile');
                const status = document.getElementById('ktpStatus');
                const area = document.getElementById('ktpArea');

                // Validasi: hanya terima file bertipe gambar (image/*)
                if (!file.type.startsWith('image/')) {
                    // TOLAK: bukan file gambar
                    alert('⚠️ File yang Anda upload bukan foto KTP!\nHanya file gambar (JPG, PNG, WEBP) yang diterima.');
                    this.value = ''; // Kosongkan input
                    namaFile.textContent = 'Foto KTP';
                    status.textContent = 'Upload gagal! Hanya terima foto KTP asli.';
                    status.className = 'text-[10px] text-red-400 font-medium';
                    area.className = area.className.replace('border-slate-200', 'border-red-300');
                    return;
                }

                // BERHASIL: kompres foto KTP
                const fileKompres = await kompresGambar(file);
                gantiFileInput(this, fileKompres);

                // Update tampilan area KTP: hijau = berhasil
                namaFile.textContent = '✓ ' + file.name;
                namaFile.className = 'text-xs sm:text-sm font-bold text-green-600';
                status.textContent = 'Foto KTP berhasil dipilih & dikompres (' + Math.round(fileKompres.size / 1024) + ' KB)';
                status.className = 'text-[10px] text-green-500 font-medium';
                area.className = area.className
                    .replace('border-dashed', 'border-solid')
                    .replace('border-slate-200', 'border-green-300')
                    .replace('border-red-300', 'border-green-300');
            });

        });
    </script>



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
                        <span class="material-symbols-outlined text-sm">public</span>
                    </div>
                    <div
                        class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-secondary transition-colors cursor-pointer border border-slate-100">
                        <span class="material-symbols-outlined text-sm">share</span>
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
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Tukar Tambah</a></li>
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Lelang Barang</a></li>
                </ul>
            </div>
            <!-- Kolom informasi footer: animasi fade-up, delay 3 -->
            <div data-animate="fade-up" data-delay="3">
                <h4 class="font-black text-primary mb-4 sm:mb-6 lg:mb-8 text-xs sm:text-sm uppercase tracking-widest">
                    Informasi</h4>
                <ul class="space-y-2.5 sm:space-y-4 font-body text-xs tracking-wide">
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Kebijakan Privasi</a></li>
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Syarat & Ketentuan</a>
                    </li>
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">Lokasi Cabang</a></li>
                    <li><a class="text-slate-400 hover:text-secondary transition-colors" href="#">F.A.Q</a></li>
                </ul>
            </div>
            <!-- Kolom kontak footer: animasi fade-up, delay 4 -->
            <div data-animate="fade-up" data-delay="4">
                <h4 class="font-black text-primary mb-4 sm:mb-6 lg:mb-8 text-xs sm:text-sm uppercase tracking-widest">Kontak
                    Kami</h4>
                <ul class="space-y-2.5 sm:space-y-4 font-body text-xs tracking-wide">
                    <li class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-sm text-secondary">mail</span>
                        hello@zaycell.id
                    </li>
                    <li class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-sm text-secondary">call</span>
                        +62 812-3456-7890
                    </li>
                    <li class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-sm text-secondary">location_on</span>
                        Jakarta, Indonesia
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-8 sm:mt-12 lg:mt-20 pt-6 sm:pt-8 border-t border-slate-100">
            <p class="text-slate-400 text-[10px] tracking-widest font-black uppercase text-center md:text-left">
                © 2026 Zay Cell Seluruh Hak Cipta Dilindungi
            </p>
        </div>
    </footer>
@endsection