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

    <!-- Tailwind CSS via CDN beserta plugin forms & container-queries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Google Fonts: Manrope (headings) & Inter (body text) -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Material Symbols (ikon Google) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Alpine.js untuk logika interaktif (Buka/Tutup Sidebar) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Konfigurasi kustom Tailwind: warna, border-radius, dan font sesuai desain -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    /* Skema warna Material Design 3 yang disesuaikan untuk Zay Cell */
                    colors: {
                        "background": "#f7f9fb",
                        "secondary": "#0058be",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#271902",
                        "on-primary": "#ffffff",
                        "primary-fixed": "#d8e3fb",
                        "outline-variant": "#c5c6cd",
                        "tertiary-fixed": "#fadfb8",
                        "primary": "#091426",
                        "on-primary-fixed-variant": "#3c475a",
                        "on-background": "#191c1e",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-primary-fixed": "#111c2d",
                        "surface": "#f7f9fb",
                        "surface-tint": "#545f73",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#ddc39d",
                        "inverse-on-surface": "#eff1f3",
                        "on-secondary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "outline": "#75777d",
                        "secondary-container": "#2170e4",
                        "primary-fixed-dim": "#bcc7de",
                        "surface-container": "#eceef0",
                        "on-secondary-container": "#fefcff",
                        "on-surface-variant": "#45474c",
                        "inverse-primary": "#bcc7de",
                        "primary-container": "#1e293b",
                        "on-surface": "#191c1e",
                        "surface-dim": "#d8dadc",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f2f4f6",
                        "on-tertiary-fixed-variant": "#564427",
                        "surface-bright": "#f7f9fb",
                        "inverse-surface": "#2d3133",
                        "on-error": "#ffffff",
                        "on-tertiary-container": "#a38c6a",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#d8e2ff",
                        "surface-variant": "#e0e3e5",
                        "tertiary-container": "#35260c",
                        "on-secondary-fixed": "#001a42",
                        "on-secondary-fixed-variant": "#004395",
                        "surface-container-high": "#e6e8ea",
                        "on-primary-container": "#8590a6",
                        "tertiary": "#1e1200",
                        "surface-container-highest": "#e0e3e5"
                    },
                    /* Border radius kustom */
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    /* Font family: headline untuk judul, body/label untuk teks biasa */
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>

    <!-- Style dasar: font default, ikon Material Symbols, dan efek glass -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Manrope', sans-serif; }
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
            .p-4, .p-5, .p-6, .p-8, .p-10, .p-12, .p-16 { padding: 1rem !important; }
            .px-4, .px-6, .px-8, .px-10 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-4, .py-6, .py-8, .py-10 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            .gap-4, .gap-6, .gap-8 { gap: 1rem !important; }
            
            /* Kurangi jarak margin vertikal antar elemen */
            .space-y-6 > :not([hidden]) ~ :not([hidden]),
            .space-y-8 > :not([hidden]) ~ :not([hidden]) {
                --tw-space-y-reverse: 0;
                margin-top: calc(1rem * calc(1 - var(--tw-space-y-reverse))) !important;
                margin-bottom: calc(1rem * var(--tw-space-y-reverse)) !important;
            }
            
            /* Rampingkan ukuran judul (heading) agar tidak memakan terlalu banyak ruang di mobile */
            .text-2xl { font-size: 1.25rem !important; line-height: 1.75rem !important; }
            .text-3xl { font-size: 1.5rem !important; line-height: 2rem !important; }
            .text-4xl { font-size: 1.875rem !important; line-height: 2.25rem !important; }
            
            /* Rampingkan radius sudut (rounded) yang terlalu membulat di layar kecil */
            .rounded-\[2rem\], .rounded-\[2\.5rem\] { border-radius: 1.25rem !important; }
        }
    </style>
</head>

{{-- Body: layout flex horizontal, sidebar kiri + konten kanan, full height --}}
<body class="bg-background text-on-background flex h-screen overflow-hidden">

    {{-- ============================================================ --}}
    {{-- SIDEBAR + MOBILE NAV via Komponen Reusable (DRY)             --}}
    {{-- type="admin" → menu sidebar & mobile nav untuk admin         --}}
    {{-- Komponen ini juga merender mobile bottom navigation          --}}
    {{-- ============================================================ --}}
    <x-sidebar type="admin" />

    {{-- ============================================================ --}}
    {{-- AREA KONTEN UTAMA (scrollable): Diberi gradasi halus untuk membedakan secara kontras dari sidebar kiri --}}
    {{-- ============================================================ --}}
    <main class="flex-1 h-screen overflow-y-auto relative bg-gradient-to-tr from-slate-50/50 via-white to-slate-100/30 dark:from-slate-950 dark:via-slate-900/20 dark:to-slate-950">

        {{-- ======================================================== --}}
        {{-- TOP HEADER BAR: Search & Filter                          --}}
        {{-- Menggunakan Alpine.js untuk logika toggle pencarian      --}}
        {{-- Dihidupkan hanya di halaman selain:                      --}}
        {{-- - Pinjaman Aktif (admin.pinjaman)                         --}}
        {{-- - Riwayat Transaksi (admin.riwayat)                      --}}
        {{-- - Barang Gadai (admin.barang)                            --}}
        {{-- - Pengaturan (admin.pengaturan)                          --}}
        {{-- - Live Chat (admin.chat)                                 --}}
        {{-- [KOMENTAR INDO] Jarak space putih dan tombol filter      --}}
        {{-- dihapus untuk kelima halaman di atas agar mentok ke atas. --}}
        {{-- ======================================================== --}}
        @if(!Request::routeIs(['admin.pinjaman', 'admin.riwayat', 'admin.barang', 'admin.pengaturan', 'admin.chat', 'admin.chat.room', 'admin.detail']))
        <header x-data="{ showSearch: true }" class="sticky top-0 z-10 h-16 w-full bg-slate-50/70 dark:bg-slate-900/70 backdrop-blur-xl flex justify-between items-center px-6 shadow-[0_20px_40px_rgba(9,20,38,0.05)]">
            
            {{-- Kolom pencarian: Hanya muncul di halaman dashboard --}}
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                @if(Request::routeIs('admin.dashboard'))
                <div x-show="showSearch" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="relative w-full">
                    
                    {{-- Form pencarian untuk memproses filter di backend --}}
                    <form action="{{ route('admin.dashboard') }}" method="GET">
                        <!-- Ikon search di dalam input -->
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-primary-container">search</span>
                        <input
                            name="cari"
                            value="{{ request('cari') }}"
                            class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-secondary/30 transition-all text-sm"
                            placeholder="Cari agunan, ID pinjaman, atau pelanggan..."
                            type="text"
                        >
                    </form>
                </div>
                @endif
            </div>

            {{-- Tombol aksi: Filter (Pencarian disembunyikan saat diklik) --}}
            <div class="flex items-center gap-6">
                <!-- Tombol Filter: Toggle visibilitas bar pencarian -->
                <button @click="showSearch = !showSearch" 
                        class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                    <span class="material-symbols-outlined text-secondary" :class="!showSearch ? 'rotate-180' : ''">filter_list</span>
                    <span class="text-sm font-semibold text-slate-700" x-text="showSearch ? 'Filter' : 'Tampilkan Cari'">Filter</span>
                </button>
            </div>
        </header>
        @endif

        {{-- ======================================================== --}}
        {{-- AREA KONTEN HALAMAN (di-inject dari child view)           --}}
        {{-- ======================================================== --}}
        @yield('content')

    </main>

    {{-- Toast Notification --}}
    @if(session('success'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 4000)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-8"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-8"
         class="fixed top-6 right-6 z-[9999] bg-white border border-slate-100 shadow-xl rounded-xl px-4 py-3 flex items-center gap-3 max-w-sm">
        <span class="material-symbols-outlined text-emerald-500 text-xl">check_circle</span>
        <p class="text-[11px] font-bold text-slate-700">{{ session('success') }}</p>
        <button @click="show = false" class="text-slate-400 hover:text-slate-600 ml-2">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    </div>
    @endif

</body>
</html>
