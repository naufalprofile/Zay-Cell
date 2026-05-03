{{--
============================================================
KOMPONEN SIDEBAR REUSABLE (DRY - Don't Repeat Yourself)
============================================================
Komponen ini dipakai oleh KEDUA layout: admin & nasabah.
Cukup ubah 1 file ini jika ingin mengganti warna, logo, atau font.

CARA PAKAI:
- Di layout admin : <x-sidebar type="admin" />
- Di layout nasabah : <x-sidebar type="nasabah" />

PROP:
- $type (string) : 'admin' atau 'nasabah'
--}}

@props(['type' => 'nasabah'])

{{-- ============================================================ --}}
{{-- PHP: Konfigurasi menu berdasarkan tipe pengguna --}}
{{-- Semua data menu didefinisikan di sini agar sidebar desktop --}}
{{-- dan mobile bottom nav selalu sinkron (tidak mismatch). --}}
{{-- ============================================================ --}}
@php
    // --- Deteksi route aktif saat ini ---
    $currentRoute = request()->route()?->getName() ?? '';

    // --- Konfigurasi yang berbeda antara Admin dan Nasabah ---
    if ($type === 'admin') {
        // Subtitle di bawah logo
        $subtitle = 'Kustodian Terverifikasi';

        // Label role di profil sidebar bawah
        $roleLabel = 'Admin Utama';

        // Teks tombol CTA besar di sidebar
        $ctaText = 'Pengajuan Baru';
        $ctaRoute = 'admin.dashboard';

        // Route untuk aksi logout
        $logoutRoute = 'admin.logout';

        // Daftar menu sidebar (urutan sesuai desain admin)
        $menuItems = [
            ['label' => 'Dashboard',          'icon' => 'dashboard',              'route' => 'admin.dashboard'],
            ['label' => 'Pinjaman Aktif',     'icon' => 'account_balance_wallet', 'route' => 'admin.pinjaman'],
            ['label' => 'Riwayat Transaksi',  'icon' => 'receipt_long',           'route' => 'admin.riwayat'],
            ['label' => 'Barang Gadai',       'icon' => 'inventory_2',            'route' => 'admin.barang'],
            ['label' => 'Pengaturan',         'icon' => 'settings',               'route' => 'admin.pengaturan'],
            ['label' => 'Live Chat',          'icon' => 'forum',                  'route' => 'admin.chat'],
        ];

        // Menu untuk mobile bottom nav (maksimal 4 item + tombol tengah)
        $mobileMenuItems = [
            ['label' => 'Dash',     'icon' => 'dashboard',              'route' => 'admin.dashboard'],
            ['label' => 'Pinjaman', 'icon' => 'account_balance_wallet', 'route' => 'admin.pinjaman'],
            // Tombol tengah (add) ditangani terpisah di HTML
            ['label' => 'Barang',   'icon' => 'inventory_2',            'route' => 'admin.barang'],
            ['label' => 'Chat',     'icon' => 'forum',                  'route' => 'admin.chat'],
        ];

    } else {
        // --- Konfigurasi untuk NASABAH ---
        $subtitle = 'Nasabah Terverifikasi';
        $roleLabel = 'Nasabah';
        $ctaText = 'Ajukan Gadai Baru';
        $ctaRoute = 'gadai.form';
        $logoutRoute = 'nasabah.logout';

        // Daftar menu sidebar nasabah (5 item sesuai kebutuhan)
        $menuItems = [
            ['label' => 'Dashboard Utama',       'icon' => 'dashboard',     'route' => 'user.dashboard'],
            ['label' => 'Barang Gadai Saya',     'icon' => 'inventory_2',   'route' => 'user.barang'],
            ['label' => 'Tagihan & Jatuh Tempo', 'icon' => 'receipt_long',  'route' => 'user.tagihan'],
            ['label' => 'Live Chat',             'icon' => 'forum',         'route' => 'user.chat'],
            ['label' => 'Profil & Keamanan',     'icon' => 'shield_person', 'route' => 'user.profil'],
        ];

        // Menu untuk mobile bottom nav nasabah
        $mobileMenuItems = [
            ['label' => 'Home',   'icon' => 'dashboard',     'route' => 'user.dashboard'],
            ['label' => 'Barang', 'icon' => 'inventory_2',   'route' => 'user.barang'],
            // Tombol tengah (add) ditangani terpisah di HTML
            ['label' => 'Chat',   'icon' => 'forum',         'route' => 'user.chat'],
            ['label' => 'Profil', 'icon' => 'shield_person', 'route' => 'user.profil'],
        ];
    }
@endphp

{{-- ============================================================ --}}
{{-- SIDEBAR DESKTOP (Dapat dibuka/tutup & Ramping) --}}
{{-- Menggunakan Alpine.js untuk manajemen status (isCollapsed) --}}
{{-- ============================================================ --}}
<aside
    x-data="{ 
        isCollapsed: localStorage.getItem('sidebar-collapsed') === 'true',
        toggle() {
            this.isCollapsed = !this.isCollapsed;
            localStorage.setItem('sidebar-collapsed', this.isCollapsed);
        }
    }"
    :class="isCollapsed ? 'w-20' : 'w-64'"
    class="hidden md:flex flex-col h-full py-6 bg-slate-50 dark:bg-slate-950 border-r-0 font-manrope text-[13px] font-medium transition-all duration-300 relative group">
    
    {{-- Tombol Toggle: Muncul saat hover sidebar --}}
    <button 
        @click="toggle()"
        class="absolute -right-3 top-10 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full p-1 shadow-md hover:text-secondary transition-all z-30 opacity-0 group-hover:opacity-100">
        <span class="material-symbols-outlined text-[18px] block" :class="isCollapsed ? 'rotate-180' : ''">chevron_left</span>
    </button>

    {{-- Logo & Nama Aplikasi --}}
    <div class="px-5 mb-8 flex items-center gap-3 overflow-hidden">
        <div class="w-10 h-10 bg-secondary rounded-xl flex-shrink-0 flex items-center justify-center text-white shadow-lg">
            <span class="material-symbols-outlined">account_balance</span>
        </div>
        <div x-show="!isCollapsed" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-[-10px]" x-transition:enter-end="opacity-100 translate-x-0" class="whitespace-nowrap">
            <h1 class="text-[15px] font-extrabold text-slate-900 dark:text-white leading-tight">Portal Zay Cell</h1>
            <p class="text-[9px] uppercase tracking-widest text-on-primary-container opacity-70">{{ $subtitle }}</p>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MENU NAVIGASI: Dirampingkan (padding & text size) --}}
    {{-- ======================================================== --}}
    <nav class="flex-1 space-y-1 overflow-y-auto custom-scrollbar">
        @foreach($menuItems as $item)
            @php
                $isActive = str_starts_with($currentRoute, $item['route']) || $currentRoute === $item['route'];
            @endphp

            @if($isActive)
                {{-- Menu Aktif --}}
                <a class="flex items-center gap-3 py-2.5 px-4 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 rounded-xl mx-3 font-bold transition-all duration-300"
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}">
                    <span class="material-symbols-outlined flex-shrink-0">{{ $item['icon'] }}</span>
                    <span x-show="!isCollapsed" class="whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
            @else
                {{-- Menu Non-Aktif --}}
                <a class="flex items-center gap-3 py-2.5 px-4 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 mx-3 rounded-xl transition-all hover:translate-x-1 duration-200"
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}">
                    <span class="material-symbols-outlined flex-shrink-0">{{ $item['icon'] }}</span>
                    <span x-show="!isCollapsed" class="whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach

        {{-- INFO: Menu 'Keluar' untuk Nasabah dihapus sesuai permintaan --}}
    </nav>

    {{-- ======================================================== --}}
    {{-- BAGIAN BAWAH: Profil User --}}
    {{-- (Tombol Ajukan Gadai Baru dihapus sesuai permintaan) --}}
    {{-- ======================================================== --}}
    <div class="px-4 mt-auto">
        {{-- Hanya tampilkan CTA jika tipe bukan nasabah (misal Admin masih butuh) --}}
        @if($type !== 'nasabah')
            <a href="{{ route($ctaRoute) }}"
                x-show="!isCollapsed"
                class="w-full py-3.5 mb-6 bg-gradient-to-br from-secondary to-secondary-container text-white rounded-xl font-bold text-[13px] shadow-lg hover:opacity-90 transition-all active:scale-95 block text-center">
                {{ $ctaText }}
            </a>
        @endif

        {{-- Profil pengguna --}}
        <div class="flex items-center gap-3 px-2 py-3 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="w-9 h-9 bg-secondary rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-[11px] border-2 border-white shadow-sm">
                {{ substr(Auth::user()->nama_lengkap, 0, 2) }}
            </div>
            <div x-show="!isCollapsed" class="overflow-hidden whitespace-nowrap">
                <p class="text-[12px] font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->nama_lengkap }}</p>
                <p class="text-[9px] text-slate-500 uppercase tracking-tighter">{{ $roleLabel }}</p>
            </div>

            {{-- Tombol Logout (Ikon Panah Keluar) --}}
            <form action="{{ route($logoutRoute) }}" method="POST" class="ml-auto" x-show="!isCollapsed">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Keluar">
                    <span class="material-symbols-outlined text-lg">logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<style>
    /* Scrollbar halus untuk sidebar */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

{{-- ============================================================ --}}
{{-- MOBILE BOTTOM NAVIGATION (hanya tampil di layar kecil) --}}
{{-- Menu diambil dari $mobileMenuItems agar sinkron dengan --}}
{{-- sidebar desktop (tidak ada mismatch informasi) --}}
{{-- ============================================================ --}}
<div
    class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-white border-t border-slate-100 flex items-center justify-around z-50">

    {{-- 2 menu pertama (sebelum tombol tengah) --}}
    @foreach(array_slice($mobileMenuItems, 0, 2) as $item)
        @php $isActiveMobile = str_starts_with($currentRoute, $item['route']); @endphp
        <a href="{{ route($item['route']) }}"
            class="flex flex-col items-center gap-1 {{ $isActiveMobile ? 'text-secondary' : 'text-slate-400' }}">
            <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
            <span class="text-[10px] font-bold">{{ $item['label'] }}</span>
        </a>
    @endforeach

    {{-- Tombol Tengah: ikon + (menonjol ke atas, desain sama persis) --}}
    <a href="{{ route($ctaRoute) }}"
        class="w-12 h-12 bg-secondary text-white rounded-full flex items-center justify-center -mt-6 shadow-lg border-4 border-white">
        <span class="material-symbols-outlined">add</span>
    </a>

    {{-- 2 menu terakhir (setelah tombol tengah) --}}
    @foreach(array_slice($mobileMenuItems, 2, 2) as $item)
        @php $isActiveMobile = str_starts_with($currentRoute, $item['route']); @endphp
        <a href="{{ route($item['route']) }}"
            class="flex flex-col items-center gap-1 {{ $isActiveMobile ? 'text-secondary' : 'text-slate-400' }}">
            <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
            <span class="text-[10px] font-bold">{{ $item['label'] }}</span>
        </a>
    @endforeach
</div>