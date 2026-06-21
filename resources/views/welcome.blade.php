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
                <!-- Gambar hero: lurus tanpa rotasi, ukuran diperkecil -->
                <div
                    class="aspect-[4/3] sm:aspect-square rounded-2xl sm:rounded-3xl lg:rounded-[2.5rem] overflow-hidden shadow-xl sm:shadow-2xl bg-primary max-w-xs sm:max-w-sm lg:max-w-md mx-auto">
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

    <!-- Tentang Kami Section (Dirampingkan padding-nya lagi) -->
    <section class="py-6 sm:py-10 lg:py-12 overflow-hidden" id="about">
        <!-- Perbaikan: Lebar layout tentang kami di-reduce sedikit -->
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 xl:gap-20 items-center">
                <!-- Grid foto: animasi muncul dari kiri -->
                <div data-animate="fade-left" class="lg:w-1/2 relative">
                    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:max-w-md mx-auto">
                        <div class="space-y-2 sm:space-y-3 pt-6 sm:pt-8 lg:pt-10">
                            <div class="rounded-xl sm:rounded-2xl overflow-hidden h-24 sm:h-32 lg:h-48 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                            <div class="rounded-xl sm:rounded-2xl overflow-hidden h-16 sm:h-24 lg:h-32 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1542744173-8e7e5141b2b1?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                        </div>
                        <div class="space-y-2 sm:space-y-3">
                            <div class="rounded-xl sm:rounded-2xl overflow-hidden h-16 sm:h-24 lg:h-32 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1554224155-1696413575b8?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
                            <div class="rounded-xl sm:rounded-2xl overflow-hidden h-24 sm:h-32 lg:h-48 bg-slate-100">
                                <img class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700"
                                    src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=500&auto=format&fit=crop&q=70"
                                    loading="lazy">
                            </div>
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
                    <!-- Perbaikan: Teks paragraf di-kecilin sedikit -->
                    <p class="text-xs sm:text-sm lg:text-base text-on-surface-variant leading-relaxed font-body">
                        Zay Cell lahir dari kebutuhan akan layanan keuangan mikro yang bermartabat. Kami memahami bahwa
                        setiap barang yang Anda gadaikan memiliki nilai emosional dan materi yang tinggi.
                    </p>
                    <!-- Perbaikan: Teks paragraf di-kecilin sedikit -->
                    <p class="text-[11px] sm:text-xs lg:text-sm text-on-surface-variant leading-relaxed font-body">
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
                        <span
                            class="material-symbols-outlined text-xl sm:text-2xl text-secondary group-hover:text-white">smartphone</span>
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
                        <span
                            class="material-symbols-outlined text-xl sm:text-2xl text-secondary group-hover:text-white">laptop_mac</span>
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
                        <span
                            class="material-symbols-outlined text-xl sm:text-2xl text-secondary group-hover:text-white">tablet_mac</span>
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
    <!-- Form Pengajuan Gadai Section (Di-reduce lebarnya & tingginya biar lebih kompak) -->
    <section class="py-4 sm:py-8 lg:py-10" id="ajukan">
        <!-- Perbaikan: Lebar layout form di-reduce jadi max-w-4xl biar lebih kompak -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-primary rounded-2xl sm:rounded-[2rem] lg:rounded-[2.5rem] overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-xl sm:shadow-2xl">

                <!-- ================================================ -->
                <!-- KOLOM KIRI: Alur/Flow Pengajuan Gadai             -->
                <!-- Menjelaskan langkah-langkah yang harus dilakukan   -->
                <!-- ================================================ -->
                <!-- Perbaikan: Padding dikurangin & spasi antar elemen dikecilin -->
                <div data-animate="fade-left" class="p-3 sm:p-5 lg:p-6 space-y-3 sm:space-y-4 bg-primary text-white">
                    <!-- Judul section (dikecilkan sedikit) -->
                    <h2 class="text-lg sm:text-xl lg:text-2xl font-extrabold leading-tight">Alur Pengajuan Gadai</h2>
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
                                    Login pakai <strong>Nama Lengkap</strong> sebagai username, password 6 digit terakhir
                                    pin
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
                <!-- Perbaikan: Padding kolom kanan dikurangin biar form lebih kompak -->
                <div data-animate="fade-right" class="p-3 sm:p-5 lg:p-6 bg-white">
                    <!-- Form menggunakan Magic Registration (rute gadai.simpan) -->
                    <form id="formGadai" action="{{ route('gadai.simpan') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-4 sm:space-y-5">
                        @csrf

                        <!-- Baris 1: Nama Lengkap & Nomor WhatsApp -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_lengkap"
                                    class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                    placeholder="John Doe" value="{{ old('nama_lengkap') }}" required>
                                <span class="text-[11px] text-red-500 font-bold block mt-1 @error('nama_lengkap') @else hidden @enderror" id="error_nama_lengkap">
                                    @error('nama_lengkap') {{ $message }} @enderror
                                </span>
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Nomor
                                    WhatsApp</label>
                                <input type="tel" name="nomor_wa"
                                    class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                    placeholder="+62896xxxx" value="{{ old('nomor_wa') }}" required
                                    oninput="this.value = this.value.replace(/[^0-9+]/g, ''); if(this.value.startsWith('0')) this.value = '+62' + this.value.substring(1); if(this.value.startsWith('62')) this.value = '+' + this.value;">
                                <span class="text-[11px] text-red-500 font-bold block mt-1 @error('nomor_wa') @else hidden @enderror" id="error_nomor_wa">
                                    @error('nomor_wa') {{ $message }} @enderror
                                </span>
                            </div>
                        </div>

                        <!-- Baris Tambahan: NIK KTP (Digunakan sebagai Password) -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">NIK
                                KTP (16 Digit)</label>
                            <input type="text" name="nik"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="3201xxxxxxxxxxxx" minlength="16" maxlength="16" value="{{ old('nik') }}" required>
                            <span class="text-[11px] text-red-500 font-bold block mt-1 @error('nik') @else hidden @enderror" id="error_nik">
                                @error('nik') {{ $message }} @enderror
                            </span>
                            <p class="text-[9px] text-slate-400 font-medium">*6 digit terakhir NIK Anda akan digunakan
                                sebagai Password login.</p>
                        </div>

                        <!-- Baris 2: Alamat Lengkap -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Alamat
                                Lengkap</label>
                            <input type="text" name="alamat"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="Jl. Contoh No. 123, Kota, Provinsi" value="{{ old('alamat') }}" required>
                            <span class="text-[11px] text-red-500 font-bold block mt-1 @error('alamat') @else hidden @enderror" id="error_alamat">
                                @error('alamat') {{ $message }} @enderror
                            </span>
                        </div>

                        <!-- Baris 3: Deskripsi Barang & Kelengkapan -->
                        <div class="space-y-1.5">
                            <label
                                class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-slate-400">Deskripsi
                                Barang & Kelengkapan</label>
                            <textarea name="deskripsi"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border-none rounded-xl sm:rounded-2xl focus:ring-2 focus:ring-secondary/30 transition-all font-medium text-sm"
                                placeholder="Contoh: iPhone 14 Pro 256GB, Fullset, Body Mulus 98%, Charger + Box" rows="6"
                                required>{{ old('deskripsi') }}</textarea>
                            <span class="text-[11px] text-red-500 font-bold block mt-1 @error('deskripsi') @else hidden @enderror" id="error_deskripsi">
                                @error('deskripsi') {{ $message }} @enderror
                            </span>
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
                                            KTP wajib asli</p>
                                    </div>
                                    <!-- Input file tersembunyi untuk KTP -->
                                    <input type="file" name="foto_ktp" accept="image/*" class="hidden" id="ktp_input"
                                        required>
                                    <button type="button" onclick="document.getElementById('ktp_input').click()"
                                        class="bg-white px-3 py-1.5 rounded-lg text-[10px] font-black shadow-sm border border-slate-100 hover:bg-slate-50 transition-colors uppercase tracking-wider shrink-0">Pilih</button>
                                </div>
                            </div>
                            <span class="text-[11px] text-red-500 font-bold block mt-1 @error('foto_ktp') @else hidden @enderror" id="error_foto_ktp">
                                @error('foto_ktp') {{ $message }} @enderror
                            </span>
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
                            <span class="text-[11px] text-red-500 font-bold block mt-1 @if($errors->has('foto_barang_1') || $errors->has('foto_barang_2') || $errors->has('foto_barang_3')) @else hidden @endif" id="error_foto_barang">
                                @if($errors->has('foto_barang_1'))
                                    {{ $errors->first('foto_barang_1') }}
                                @elseif($errors->has('foto_barang_2'))
                                    {{ $errors->first('foto_barang_2') }}
                                @elseif($errors->has('foto_barang_3'))
                                    {{ $errors->first('foto_barang_3') }}
                                @endif
                            </span>
                        </div>

                        <!-- Tombol submit pengajuan (ukuran teks & padding dikecilkan sedikit) -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-secondary to-secondary-container text-white py-2.5 sm:py-3 rounded-xl font-black text-xs sm:text-sm shadow-xl shadow-blue-100 hover:opacity-95 transition-all uppercase tracking-tighter font-headline">
                            Kirim Pengajuan Gadai
                        </button>
                    </form>

                    <!-- INFO SUKSES PERSISTEN (Ramping & Modern - Di-reduce dan dirampingkan) -->
                    <div id="sukses_info_container"
                        class="mt-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shadow-sm animate-fade-in text-sm {{ session('gadai_sukses_info') ? '' : 'hidden' }}">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-emerald-600 text-xl font-bold">check_circle</span>
                            <div>
                                <h3 class="font-bold text-slate-800 text-sm">Pengajuan Berhasil Dikirim!</h3>
                                <p class="text-[11px] text-slate-550 font-medium">Akun Anda telah dibuat otomatis oleh
                                    sistem.</p>
                            </div>
                        </div>

                        <div class="space-y-2 bg-white p-3 rounded-xl border border-emerald-100/50">
                            <!-- Kode Booking -->
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Kode
                                    Booking</span>
                                <span id="sukses_booking"
                                    class="font-bold text-emerald-600 tracking-tight select-all">{{ session('gadai_sukses_info')['booking'] ?? '' }}</span>
                            </div>
                            <hr class="border-slate-100">
                            <!-- Username -->
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Username</span>
                                <span id="sukses_nama"
                                    class="font-bold text-slate-850 select-all">{{ session('gadai_sukses_info')['nama'] ?? '' }}</span>
                            </div>
                            <hr class="border-slate-100">
                            <!-- Password -->
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Password</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono text-slate-700 tracking-widest">••••••</span>
                                    <!-- Tombol Copy Langsung Salin Tanpa Tampil Password -->
                                    <button type="button" id="sukses_copy_btn" data-password="{{ session('gadai_sukses_info')['password'] ?? '' }}"
                                        onclick="salinPassword(this)"
                                        class="p-1 text-slate-450 hover:text-emerald-600 hover:bg-slate-50 rounded transition-colors flex items-center"
                                        title="Salin Password">
                                        <span class="material-symbols-outlined text-base">content_copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Pemberitahuan Penting -->
                        <div class="mt-3 text-center">
                            <p class="text-[11px] text-slate-650 font-semibold mb-2">
                                ⚠️ Ingat password dan username anda untuk login!
                            </p>
                            <a href="{{ route('admin.login') }}"
                                class="inline-block w-full py-2 bg-slate-900 text-white text-center rounded-xl font-bold text-xs hover:bg-slate-800 transition-all">
                                Masuk ke Halaman Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- SCRIPT: Kompresi Gambar (WebP) & Validasi KTP                -->
    <!-- Script ini khusus untuk halaman form pengajuan gadai          -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // === FUNGSI KOMPRESI & KONVERSI GAMBAR KE WEBP ===
            // Mengubah format gambar menjadi WebP dan mengompres ukurannya (KB)
            // agar sangat ringan untuk diunggah ke server Zay-Cell.
            function kompresGambar(fileAsli, ukuranMaksKB = 200) {
                return new Promise(function (selesai) {
                    const pembaca = new FileReader();
                    pembaca.onload = function (event) {
                        const gambar = new Image();
                        gambar.onload = function () {
                            const kanvas = document.createElement('canvas');

                            // Dimensi maksimal gambar disesuaikan secara proporsional
                            const lebarMaks = 1200;
                            const tinggiMaks = 1200;
                            let lebarBaru = gambar.width;
                            let tinggiBaru = gambar.height;

                            if (lebarBaru > lebarMaks) {
                                tinggiBaru = Math.round(tinggiBaru * lebarMaks / lebarBaru);
                                lebarBaru = lebarMaks;
                            }
                            if (tinggiBaru > tinggiMaks) {
                                lebarBaru = Math.round(lebarBaru * tinggiMaks / tinggiBaru);
                                tinggiBaru = tinggiMaks;
                            }

                            kanvas.width = lebarBaru;
                            kanvas.height = tinggiBaru;
                            const konteks = kanvas.getContext('2d');
                            konteks.drawImage(gambar, 0, 0, lebarBaru, tinggiBaru);

                            // Selalu simpan dalam format image/webp dengan kualitas seimbang 75%
                            kanvas.toBlob(function (blob) {
                                const namaFileAsli = fileAsli.name;
                                const indexTitik = namaFileAsli.lastIndexOf('.');
                                const namaTanpaEkstensi = indexTitik !== -1 ? namaFileAsli.substring(0, indexTitik) : namaFileAsli;
                                const namaFileWebp = namaTanpaEkstensi + '.webp';

                                const fileKompres = new File([blob], namaFileWebp, {
                                    type: 'image/webp',
                                    lastModified: Date.now()
                                });
                                selesai(fileKompres);
                            }, 'image/webp', 0.75);
                        };
                        gambar.src = event.target.result;
                    };
                    pembaca.readAsDataURL(fileAsli);
                });
            }


            // === FUNGSI GANTI FILE INPUT DENGAN FILE TERKOMPRES ===
            // Memasukkan file terkompresi ke dalam input file menggunakan DataTransfer API
            function gantiFileInput(inputElement, fileKompres) {
                const dt = new DataTransfer();
                dt.items.add(fileKompres);
                inputElement.files = dt.files;
            }


            // === FUNGSI UPDATE TAMPILAN KOTAK UPLOAD SETELAH FILE DIPILIH ===
            function updateTampilanKotak(nomorBarang) {
                const ikon = document.getElementById('ikonBarang' + nomorBarang);
                const label = document.getElementById('labelBarang' + nomorBarang);
                const kotak = document.getElementById('kotakBarang' + nomorBarang);

                if (ikon && label && kotak) {
                    ikon.textContent = 'check_circle';
                    ikon.className = 'material-symbols-outlined text-green-500 text-xl sm:text-2xl';
                    ikon.style.fontVariationSettings = "'FILL' 1";

                    label.textContent = '✓ Terpilih';
                    label.className = 'text-[9px] sm:text-[10px] font-bold text-green-500';

                    kotak.className = kotak.className
                        .replace('border-dashed', 'border-solid')
                        .replace('border-slate-200', 'border-green-300')
                        + ' bg-green-50/50';
                }
            }


            // === EVENT LISTENER UNTUK GAMBAR BARANG ===
            document.getElementById('barang1').addEventListener('change', async function () {
                if (this.files[0]) {
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(1);
                }
            });

            document.getElementById('barang2').addEventListener('change', async function () {
                if (this.files[0]) {
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(2);
                }
            });

            document.getElementById('barang3').addEventListener('change', async function () {
                if (this.files[0]) {
                    const fileKompres = await kompresGambar(this.files[0]);
                    gantiFileInput(this, fileKompres);
                    updateTampilanKotak(3);
                }
            });


            // === EVENT LISTENER FOTO KTP DENGAN VALIDASI ===
            document.getElementById('ktp_input').addEventListener('change', async function () {
                const file = this.files[0];
                if (!file) return;

                const namaFile = document.getElementById('ktpNamaFile');
                const status = document.getElementById('ktpStatus');
                const area = document.getElementById('ktpArea');

                if (!file.type.startsWith('image/')) {
                    alert('⚠️ File yang Anda upload bukan foto KTP!\nHanya file gambar (JPG, PNG, WEBP) yang diterima.');
                    this.value = '';
                    namaFile.textContent = 'Foto KTP';
                    status.textContent = 'Upload gagal! Hanya terima foto KTP asli.';
                    status.className = 'text-[10px] text-red-400 font-medium';
                    area.className = area.className.replace('border-slate-200', 'border-red-300');
                    return;
                }

                const fileKompres = await kompresGambar(file);
                gantiFileInput(this, fileKompres);

                namaFile.textContent = '✓ ' + fileKompres.name;
                namaFile.className = 'text-xs sm:text-sm font-bold text-green-600';
                status.textContent = 'Foto KTP berhasil dipilih & dikompres (' + Math.round(fileKompres.size / 1024) + ' KB)';
                status.className = 'text-[10px] text-green-500 font-medium';
                area.className = area.className
                    .replace('border-dashed', 'border-solid')
                    .replace('border-slate-200', 'border-green-300')
                    .replace('border-red-300', 'border-green-300');
            });


            // === VALIDASI FORM GADAI CLIENT-SIDE ===
            const form = document.getElementById('formGadai');
            form.addEventListener('submit', function (event) {
                let valid = true;

                // Ambil semua elemen input & error
                const namaInput = form.elements['nama_lengkap'];
                const waInput = form.elements['nomor_wa'];
                const nikInput = form.elements['nik'];
                const alamatInput = form.elements['alamat'];
                const deskripsiTextarea = form.elements['deskripsi'];
                const ktpInput = document.getElementById('ktp_input');
                const barang1 = document.getElementById('barang1');
                const barang2 = document.getElementById('barang2');
                const barang3 = document.getElementById('barang3');

                const errNama = document.getElementById('error_nama_lengkap');
                const errWa = document.getElementById('error_nomor_wa');
                const errNik = document.getElementById('error_nik');
                const errAlamat = document.getElementById('error_alamat');
                const errDeskripsi = document.getElementById('error_deskripsi');
                const errKtp = document.getElementById('error_foto_ktp');
                const errBarang = document.getElementById('error_foto_barang');

                // Sembunyikan semua pesan error terlebih dahulu (Reset State)
                const allErrors = [errNama, errWa, errNik, errAlamat, errDeskripsi, errKtp, errBarang];
                allErrors.forEach(err => {
                    if (err) {
                        err.classList.add('hidden');
                        err.textContent = '';
                    }
                });

                // 1. Validasi Nama Lengkap (hanya huruf, spasi, titik, tanda petik tunggal, strip, min 3 karakter)
                const namaVal = namaInput.value.trim();
                const namaRegex = /^[a-zA-Z\s.\'\-]+$/;
                if (namaVal.length < 3) {
                    errNama.textContent = 'Nama lengkap minimal harus 3 karakter.';
                    errNama.classList.remove('hidden');
                    valid = false;
                } else if (!namaRegex.test(namaVal)) {
                    errNama.textContent = 'Nama lengkap tidak boleh mengandung angka atau simbol aneh.';
                    errNama.classList.remove('hidden');
                    valid = false;
                }

                // 2. Validasi Nomor WhatsApp (harus diawali +628, minimal 10 digit, tanpa spasi/simbol)
                const waVal = waInput.value.trim();
                const waRegex = /^\+628[0-9]{7,13}$/;
                if (!waRegex.test(waVal)) {
                    errWa.textContent = 'Nomor WhatsApp harus diawali dengan +628 dan berisi angka saja tanpa spasi (contoh: +62896xxxxxxxx).';
                    errWa.classList.remove('hidden');
                    valid = false;
                }

                // 3. Validasi NIK (harus tepat 16 digit angka)
                const nikVal = nikInput.value.trim();
                const nikRegex = /^[0-9]{16}$/;
                if (!nikRegex.test(nikVal)) {
                    errNik.textContent = 'NIK KTP harus tepat 16 digit angka.';
                    errNik.classList.remove('hidden');
                    valid = false;
                }

                // 4. Validasi Alamat Lengkap (min 10 karakter, tidak boleh mengandung simbol aneh)
                const alamatVal = alamatInput.value.trim();
                const alamatRegex = /^[a-zA-Z0-9\s.,\/\\\-]+$/;
                if (alamatVal.length < 10) {
                    errAlamat.textContent = 'Alamat lengkap minimal harus 10 karakter.';
                    errAlamat.classList.remove('hidden');
                    valid = false;
                } else if (!alamatRegex.test(alamatVal) || /^[0-9]+$/.test(alamatVal)) {
                    errAlamat.textContent = 'Alamat lengkap tidak boleh mengandung simbol-simbol aneh.';
                    errAlamat.classList.remove('hidden');
                    valid = false;
                }

                // 5. Validasi Deskripsi Barang (min 10 karakter, tidak boleh simbol aneh saja)
                const deskripsiVal = deskripsiTextarea.value.trim();
                if (deskripsiVal.length < 10 || /^[0-9]+$/.test(deskripsiVal) || /^[^\w]+$/.test(deskripsiVal)) {
                    errDeskripsi.textContent = 'Deskripsi barang minimal harus 10 karakter.';
                    errDeskripsi.classList.remove('hidden');
                    valid = false;
                }

                // 6. Validasi Foto KTP (Wajib diisi & merupakan gambar valid)
                if (!ktpInput.files || ktpInput.files.length === 0) {
                    errKtp.textContent = 'Foto KTP wajib diunggah.';
                    errKtp.classList.remove('hidden');
                    valid = false;
                } else {
                    const fileKtp = ktpInput.files[0];
                    if (!fileKtp.type.startsWith('image/')) {
                        errKtp.textContent = 'Foto KTP harus berformat gambar (JPG, JPEG, PNG, WEBP).';
                        errKtp.classList.remove('hidden');
                        valid = false;
                    }
                }

                // 7. Validasi Foto Barang (Wajib 3 foto)
                if (!barang1.files[0] || !barang2.files[0] || !barang3.files[0]) {
                    errBarang.textContent = 'Foto barang tampak depan, samping, dan belakang wajib diunggah semua.';
                    errBarang.classList.remove('hidden');
                    valid = false;
                } else {
                    // Cek tipe file dari ketiga foto barang
                    const files = [barang1.files[0], barang2.files[0], barang3.files[0]];
                    let formatValid = true;
                    for (let i = 0; i < files.length; i++) {
                        if (!files[i].type.startsWith('image/')) {
                            formatValid = false;
                            break;
                        }
                    }
                    if (!formatValid) {
                        errBarang.textContent = 'Semua foto barang harus berupa gambar (JPG, JPEG, PNG, WEBP).';
                        errBarang.classList.remove('hidden');
                        valid = false;
                    }
                }

                // Jika ada input tidak valid, cegah pengiriman form
                if (!valid) {
                    event.preventDefault();
                    
                    // Cari error pertama untuk scroll & focus
                    const firstError = allErrors.find(err => err && !err.classList.contains('hidden'));
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        
                        // Ekstrak nama input dari id error
                        const inputName = firstError.id.replace('error_', '');
                        let inputEl = form.elements[inputName] || document.getElementById(inputName);
                        
                        // Custom handler jika input tersembunyi
                        if (!inputEl) {
                            if (inputName === 'foto_ktp') {
                                inputEl = document.getElementById('ktp_input');
                            } else if (inputName === 'foto_barang') {
                                inputEl = document.getElementById('barang1');
                            }
                        }
                        
                        // Berikan fokus ke input tersebut
                        if (inputEl) {
                            setTimeout(() => {
                                inputEl.focus();
                            }, 500);
                        }
                    }
                } else {
                    // Mencegah reload halaman bawaan form HTML
                    event.preventDefault();

                    // Nonaktifkan tombol submit & tampilkan indikator loading
                    const btnSubmit = form.querySelector('button[type="submit"]');
                    const originalText = btnSubmit.innerHTML;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = `
                        <div class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Mengirim...</span>
                        </div>
                    `;

                    // Kirim data form menggunakan Fetch API (AJAX)
                    fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(async response => {
                        const resData = await response.json();
                        
                        if (response.ok && resData.success) {
                            // Tampilkan toast sukses di kanan atas
                            showToast(resData.message || 'Pengajuan Gadai Berhasil Dikirim!', 'success');

                            // Masukkan data hasil response ke dalam box informasi sukses
                            const info = resData.data;
                            document.getElementById('sukses_booking').textContent = info.booking;
                            document.getElementById('sukses_nama').textContent = info.nama;
                            document.getElementById('sukses_copy_btn').setAttribute('data-password', info.password);

                            // Tampilkan box informasi sukses (hapus class hidden)
                            const container = document.getElementById('sukses_info_container');
                            container.classList.remove('hidden');
                            
                            // Scroll halus langsung ke box informasi sukses tanpa refresh
                            container.scrollIntoView({ behavior: 'smooth', block: 'center' });

                            // Reset seluruh form & kembalikan tampilan kotak upload file ke awal
                            form.reset();
                            resetUploadArea();
                        } else {
                            // Tampilkan toast gagal jika terjadi error pada validasi backend
                            let errorMsg = resData.message || 'Terjadi kesalahan saat memproses data.';
                            if (resData.errors) {
                                const firstKey = Object.keys(resData.errors)[0];
                                errorMsg = resData.errors[firstKey][0];
                            }
                            showToast(errorMsg, 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        showToast('Gagal mengirim data. Silakan periksa koneksi internet Anda!', 'error');
                    })
                    .finally(() => {
                        // Aktifkan kembali tombol submit
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalText;
                    });
                }
            });

            // Fungsi pembantu untuk mengembalikan tampilan upload ke kondisi awal
            function resetUploadArea() {
                for (let i = 1; i <= 3; i++) {
                    const ikon = document.getElementById('ikonBarang' + i);
                    const label = document.getElementById('labelBarang' + i);
                    const kotak = document.getElementById('kotakBarang' + i);
                    if (ikon && label && kotak) {
                        ikon.textContent = 'add_a_photo';
                        ikon.className = 'material-symbols-outlined text-slate-300 text-xl sm:text-2xl';
                        ikon.style.fontVariationSettings = '';
                        label.textContent = i === 1 ? 'Depan' : (i === 2 ? 'Samping' : 'Belakang');
                        label.className = 'text-[9px] sm:text-[10px] font-bold text-slate-400';
                        kotak.className = 'aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center gap-0.5 cursor-pointer hover:bg-slate-100 hover:border-secondary/30 transition-colors';
                    }
                }
                const ktpNama = document.getElementById('ktpNamaFile');
                const ktpStatus = document.getElementById('ktpStatus');
                const ktpArea = document.getElementById('ktpArea');
                if (ktpNama && ktpStatus && ktpArea) {
                    ktpNama.textContent = 'Foto KTP';
                    ktpNama.className = 'text-xs sm:text-sm font-bold text-slate-800';
                    ktpStatus.textContent = 'Hanya terima foto KTP wajib asli';
                    ktpStatus.className = 'text-[10px] text-slate-400 font-medium';
                    ktpArea.className = 'group relative bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl sm:rounded-2xl p-3 sm:p-4 transition-all hover:border-secondary/40';
                }
            }

        });

        // === FUNGSI TOAST NOTIFIKASI (KANAN ATAS KECIL) ===
        window.showToast = function (message, type = 'success') {
            // Cek apakah kontainer toast sudah ada, jika belum buat baru
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none';
                document.body.appendChild(container);
            }

            // Buat elemen toast baru
            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white text-xs sm:text-sm font-bold transition-all duration-300 transform translate-x-10 opacity-0 pointer-events-auto max-w-xs ${
                type === 'success' ? 'bg-emerald-500' : 'bg-rose-500'
            }`;

            // Pilih ikon yang sesuai
            const icon = type === 'success' ? 'check_circle' : 'error';
            toast.innerHTML = `
                <span class="material-symbols-outlined text-base sm:text-lg">${icon}</span>
                <span class="flex-1">${message}</span>
            `;

            container.appendChild(toast);

            // Munculkan animasi toast (geser ke kiri dan opacity 1)
            setTimeout(() => {
                toast.classList.remove('translate-x-10', 'opacity-0');
            }, 10);

            // Sembunyikan dan hapus toast secara otomatis setelah 4 detik
            setTimeout(() => {
                toast.classList.add('translate-x-10', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 4000);
        };

        // === FUNGSI SALIN PASSWORD KE CLIPBOARD ===
        // Mengamankan password agar tidak terlihat di layar tetapi langsung disalin
        window.salinPassword = function (tombol) {
            const password = tombol.getAttribute('data-password');
            navigator.clipboard.writeText(password).then(function () {
                const ikonOriginal = tombol.innerHTML;
                tombol.innerHTML = '<span class="material-symbols-outlined text-base">check</span>';
                tombol.classList.add('text-green-650');

                setTimeout(() => {
                    tombol.innerHTML = ikonOriginal;
                    tombol.classList.remove('text-green-650');
                }, 2000);
            }).catch(function (err) {
                console.error('Gagal menyalin: ', err);
            });
        };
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
                        <span class="material-symbols-outlined text-sm text-secondary">mail</span>
                        hello@zaycell.id
                    </li>
                    <!-- Nomor telepon dihapus sesuai permintaan -->
                    <li class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-sm text-secondary">location_on</span>
                        Curug, Bogor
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