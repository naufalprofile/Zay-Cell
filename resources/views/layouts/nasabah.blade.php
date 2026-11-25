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
    <x-vite-assets />
</head>

{{-- Body: layout flex horizontal, sidebar kiri + konten kanan, full height --}}

<body class="dashboard-shell bg-background text-on-background flex h-screen overflow-hidden">
    <x-page-loader />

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
                        <i
                            class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-on-primary-container"></i>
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
                        <i class="bi bi-funnel text-secondary"></i>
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