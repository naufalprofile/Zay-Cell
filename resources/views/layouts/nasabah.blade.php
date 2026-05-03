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
    </style>
</head>

{{-- Body: layout flex horizontal, sidebar kiri + konten kanan, full height --}}
<body class="bg-background text-on-background flex h-screen overflow-hidden">

    {{-- ============================================================ --}}
    {{-- SIDEBAR + MOBILE NAV via Komponen Reusable                   --}}
    {{-- type="nasabah" → menu sidebar & mobile nav untuk nasabah     --}}
    {{-- ============================================================ --}}
    <x-sidebar type="nasabah" />

    {{-- ============================================================ --}}
    {{-- AREA KONTEN UTAMA (scrollable)                               --}}
    {{-- ============================================================ --}}
    <main class="flex-1 h-screen overflow-y-auto relative">

        {{-- ======================================================== --}}
        {{-- TOP HEADER BAR: Search, Notifikasi, Filter               --}}
        {{-- Sticky di atas agar selalu terlihat saat scroll           --}}
        {{-- Desain 100% identik dengan admin                         --}}
        {{-- ======================================================== --}}
        <header class="sticky top-0 z-10 h-16 w-full bg-slate-50/70 dark:bg-slate-900/70 backdrop-blur-xl flex justify-between items-center px-6 shadow-[0_20px_40px_rgba(9,20,38,0.05)]">
            {{-- Kolom pencarian --}}
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                <div class="relative w-full">
                    <!-- Ikon search di dalam input -->
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-primary-container">search</span>
                    <input
                        class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-secondary/30 transition-all text-sm"
                        placeholder="Cari barang gadai, kode booking, atau status..."
                        type="text"
                    >
                </div>
            </div>

            {{-- Tombol-tombol aksi: notifikasi & filter --}}
            <div class="flex items-center gap-6">
                <!-- Tombol Notifikasi (ada badge merah) -->
                <button class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-all">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
                </button>

                <!-- Garis pemisah vertikal -->
                <div class="h-8 w-px bg-slate-200"></div>

                <!-- Tombol Filter -->
                <button class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                    <span class="material-symbols-outlined text-secondary">filter_list</span>
                    <span class="text-sm font-semibold text-slate-700">Filter</span>
                </button>
            </div>
        </header>

        {{-- ======================================================== --}}
        {{-- AREA KONTEN HALAMAN (di-inject dari child view)          --}}
        {{-- ======================================================== --}}
        @yield('content')

    </main>

</body>
</html>
