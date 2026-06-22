{{--
============================================================
Layout Khusus Dashboard Nasabah
============================================================
Layout ini IDENTIK dengan 'admin.blade.php' secara UI/desain.
Perbedaan HANYA pada:
- Title halaman (Nasabah)
- Sidebar menggunakan komponen <x-sidebar type="nasabah" />

Struktur yang SAMA PERSIS:
- Head (meta, font, Tailwind config, style)
- Body (flex horizontal: sidebar + konten)
- Top header bar (search, notifikasi, filter)
- Mobile bottom navigation (via komponen sidebar)
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Title dibedakan untuk SEO dan tab browser --}}
    <title>Portal Zay Cell - Dashboard Nasabah</title>

    <!-- 
        [KOMENTAR INDO] 
        Menggunakan Laravel Vite untuk memuat file CSS dan JS lokal hasil kompilasi.
        Ini menggantikan script CDN lama agar performa web lebih cepat, hemat bandwidth, 
        serta mendukung Purge CSS saat production untuk membuang class CSS yang tidak digunakan.
    -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts: Manrope (headings) & Inter (body text) -->
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">



    <!-- Alpine.js untuk logika interaktif (Buka/Tutup Sidebar) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Style dasar: font default, ikon Material Symbols, dan efek glass -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-headline {
            font-family: 'Manrope', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .bg-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
        }

        /* 
         * [KOMENTAR INDO] 
         * Kode CSS ini ditambahkan untuk merampingkan (reduce) seluruh elemen 
         * (padding, margin, gap, dan ukuran teks) secara global khusus di perangkat mobile.
         * Tujuannya agar tampilan dashboard (semua halaman) menjadi jauh lebih rapi, padat, 
         * dan responsif di layar kecil tanpa harus merubah satu per satu struktur kode class 
         * Tailwind di dalam setiap file view (clean and reusable).
         */
        @media (max-width: 767px) {

            /* Kurangi ukuran padding dan gap yang terlalu besar menjadi lebih ramping */
            .p-4,
            .p-5,
            .p-6,
            .p-8,
            .p-10,
            .p-12,
            .p-16 {
                padding: 1rem !important;
            }

            .px-4,
            .px-6,
            .px-8,
            .px-10 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .py-4,
            .py-6,
            .py-8,
            .py-10 {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }

            .gap-4,
            .gap-6,
            .gap-8 {
                gap: 1rem !important;
            }

            /* Kurangi jarak margin vertikal antar elemen */
            .space-y-6> :not([hidden])~ :not([hidden]),
            .space-y-8> :not([hidden])~ :not([hidden]) {
                --tw-space-y-reverse: 0;
                margin-top: calc(1rem * calc(1 - var(--tw-space-y-reverse))) !important;
                margin-bottom: calc(1rem * var(--tw-space-y-reverse)) !important;
            }

            /* Rampingkan ukuran judul (heading) agar tidak memakan terlalu banyak ruang di mobile */
            .text-2xl {
                font-size: 1.25rem !important;
                line-height: 1.75rem !important;
            }

            .text-3xl {
                font-size: 1.5rem !important;
                line-height: 2rem !important;
            }

            .text-4xl {
                font-size: 1.875rem !important;
                line-height: 2.25rem !important;
            }

            /* Rampingkan radius sudut (rounded) yang terlalu membulat di layar kecil */
            .rounded-\[2rem\],
            .rounded-\[2\.5rem\] {
                border-radius: 1.25rem !important;
            }
        }
    </style>
</head>

{{-- Body: layout flex horizontal, sidebar kiri + konten kanan, full height --}}

<body class="bg-background text-on-background flex h-screen overflow-hidden">

    {{-- ============================================================ --}}
    {{-- SIDEBAR + MOBILE NAV via Komponen Reusable --}}
    {{-- type="nasabah" → menu sidebar & mobile nav untuk nasabah --}}
    {{-- ============================================================ --}}
    <x-sidebar type="nasabah" />

    {{-- ============================================================ --}}
    {{-- AREA KONTEN UTAMA (scrollable) --}}
    {{-- ============================================================ --}}
    <main class="flex-1 h-screen overflow-y-auto relative">

        {{-- ======================================================== --}}
        {{-- TOP HEADER BAR: Search, Notifikasi, Filter --}}
        {{-- Sticky di atas agar selalu terlihat saat scroll --}}
        {{-- Desain 100% identik dengan admin --}}
        {{-- ======================================================== --}}
        @if(request()->routeIs('user.dashboard'))
            <header x-data="{ showSearch: true }"
                class="sticky top-0 z-10 h-16 w-full bg-slate-50/70 dark:bg-slate-900/70 backdrop-blur-xl flex justify-between items-center px-6 shadow-[0_20px_40px_rgba(9,20,38,0.05)]">
                {{-- Kolom pencarian --}}
                <div x-show="showSearch" x-transition class="flex items-center gap-4 flex-1 max-w-xl">
                    <div class="relative w-full">
                        <!-- Ikon search di dalam input -->
                        <span
                            class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-primary-container">search</span>
                        <input id="globalSearchInput"
                            class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-secondary/30 transition-all text-sm"
                            placeholder="Cari barang gadai, kode booking, atau status..." type="text">
                    </div>
                </div>

                {{-- Spacer saat search disembunyikan --}}
                <div x-show="!showSearch" class="flex-1 max-w-xl"></div>

                {{-- Tombol-tombol aksi --}}
                <div class="flex items-center gap-6 ml-auto">
                    <!-- Tombol Filter -->
                    <button @click="showSearch = !showSearch"
                        class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                        <span class="material-symbols-outlined text-secondary">filter_list</span>
                        <span class="text-sm font-semibold text-slate-700">Filter</span>
                    </button>
                </div>
            </header>
        @endif

        {{-- ======================================================== --}}
        {{-- AREA KONTEN HALAMAN (di-inject dari child view) --}}
        {{-- ======================================================== --}}
        @yield('content')

    </main>

</body>

</html>