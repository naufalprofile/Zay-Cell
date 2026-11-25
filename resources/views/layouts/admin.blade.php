{{--
Layout Khusus Admin Dashboard
=============================
Layout ini menggantikan layout 'app.blade.php' untuk halaman admin.
Memiliki:
- Sidebar navigasi (desktop)
- Top header bar (search, notifikasi, filter)
- Mobile bottom navigation
- TANPA navbar publik dan footer bawaan
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Zay Cell - Dashboard Admin</title>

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
    {{-- SIDEBAR + MOBILE NAV via Komponen Reusable (DRY) --}}
    {{-- type="admin" → menu sidebar & mobile nav untuk admin --}}
    {{-- Komponen ini juga merender mobile bottom navigation --}}
    {{-- ============================================================ --}}
    <x-sidebar type="admin" />

    {{-- ============================================================ --}}
    {{-- AREA KONTEN UTAMA (scrollable): Diberi gradasi halus untuk membedakan secara kontras dari sidebar kiri --}}
    {{-- ============================================================ --}}
    <main
        class="flex-1 h-screen overflow-y-auto relative bg-gradient-to-tr from-slate-50/50 via-white to-slate-100/30 dark:from-slate-950 dark:via-slate-900/20 dark:to-slate-950">

        {{-- ======================================================== --}}
        {{-- TOP HEADER BAR: Search & Filter --}}
        {{-- Menggunakan Alpine.js untuk logika toggle pencarian --}}
        {{-- Dihidupkan hanya di halaman selain: --}}
        {{-- - Pinjaman Aktif (admin.pinjaman) --}}
        {{-- - Riwayat Transaksi (admin.riwayat) --}}
        {{-- - Barang Gadai (admin.barang) --}}
        {{-- - Pengaturan (admin.pengaturan) --}}
        {{-- - Live Chat (admin.chat) --}}
        {{-- [KOMENTAR INDO] Jarak space putih dan tombol filter --}}
        {{-- dihapus untuk kelima halaman di atas agar mentok ke atas. --}}
        {{-- ======================================================== --}}
        @if(!Request::routeIs(['admin.pinjaman', 'admin.riwayat', 'admin.barang', 'admin.pengaturan', 'admin.chat', 'admin.chat.room', 'admin.detail']))
            <header x-data="{ showSearch: true }"
                class="sticky top-0 z-10 h-16 w-full bg-slate-50/70 dark:bg-slate-900/70 backdrop-blur-xl flex justify-between items-center px-6 shadow-[0_20px_40px_rgba(9,20,38,0.05)]">

                {{-- Kolom pencarian: Hanya muncul di halaman dashboard --}}
                <div class="flex items-center gap-4 flex-1 max-w-xl">
                    @if(Request::routeIs('admin.dashboard'))
                        <div x-show="showSearch" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-x-4"
                            x-transition:enter-end="opacity-100 translate-x-0" class="relative w-full">

                            {{-- Form pencarian untuk memproses filter di backend --}}
                            <form action="{{ route('admin.dashboard') }}" method="GET">
                                <!-- Ikon search di dalam input -->
                                <i
                                    class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-on-primary-container"></i>
                                <input name="cari" value="{{ request('cari') }}"
                                    class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-secondary/30 transition-all text-sm"
                                    placeholder="Cari agunan, ID pinjaman, atau pelanggan..." type="text">
                            </form>
                        </div>
                    @endif
                </div>

                {{-- Tombol aksi: Filter (Pencarian disembunyikan saat diklik) --}}
                <div class="flex items-center gap-6">
                    <!-- Tombol Filter: Toggle visibilitas bar pencarian -->
                    <button @click="showSearch = !showSearch"
                        class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                        <i class="bi bi-funnel text-secondary"
                            :class="!showSearch ? 'rotate-180' : ''"></i>
                        <span class="text-sm font-semibold text-slate-700"
                            x-text="showSearch ? 'Filter' : 'Tampilkan Cari'">Filter</span>
                    </button>
                </div>
            </header>
        @endif

        {{-- ======================================================== --}}
        {{-- AREA KONTEN HALAMAN (di-inject dari child view) --}}
        {{-- ======================================================== --}}
        @yield('content')

    </main>

    {{-- Toast Notification --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8"
            x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-8"
            class="fixed top-6 right-6 z-[9999] bg-white border border-slate-100 shadow-xl rounded-xl px-4 py-3 flex items-center gap-3 max-w-sm">
            <i class="bi bi-check-circle text-emerald-500 text-xl"></i>
            <p class="text-[11px] font-bold text-slate-700">{{ session('success') }}</p>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 ml-2">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>
    @endif

</body>

</html>