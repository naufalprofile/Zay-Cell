{{--
============================================================
KOMPONEN SIDEBAR REUSABLE (DRY - Don't Repeat Yourself)
============================================================
Komponen ini dipakai oleh KEDUA layout: admin & nasabah.
Sekarang sudah dibuat responsive untuk mobile tanpa menggunakan
navigasi bawah (bottom navigation), sehingga tampilan mobile
tetap menggunakan sidebar di kiri seperti versi desktop.

CARA PAKAI:
- Di layout admin : <x-sidebar type="admin" />
- Di layout nasabah : <x-sidebar type="nasabah" />
--}}

@props(['type' => 'nasabah'])

@php
    // --- Deteksi rute URL yang sedang aktif ---
    $currentRoute = request()->route()?->getName() ?? '';

    // --- Konfigurasi teks dan rute berdasarkan peran (Admin / Nasabah) ---
    if ($type === 'admin') {
        $subtitle = 'Kustodian Terverifikasi';
        $roleLabel = 'Admin Utama';
        $ctaText = 'Pengajuan Baru';
        $ctaRoute = 'admin.dashboard';
        $logoutRoute = 'admin.logout';

        // Daftar menu khusus Admin
        $menuItems = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
            ['label' => 'Pinjaman Aktif', 'icon' => 'account_balance_wallet', 'route' => 'admin.pinjaman'],
            ['label' => 'Riwayat Transaksi', 'icon' => 'receipt_long', 'route' => 'admin.riwayat'],
            ['label' => 'Barang Gadai', 'icon' => 'inventory_2', 'route' => 'admin.barang'],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'admin.pengaturan'],
            ['label' => 'Live Chat', 'icon' => 'forum', 'route' => 'admin.chat'],
        ];
    } else {
        $subtitle = 'Nasabah Terverifikasi';
        $roleLabel = 'Nasabah';
        $ctaText = 'Ajukan Gadai Baru';
        $ctaRoute = 'gadai.form';
        $logoutRoute = 'nasabah.logout';

        // Daftar menu khusus Nasabah
        $menuItems = [
            ['label' => 'Dashboard Utama', 'icon' => 'dashboard', 'route' => 'user.dashboard'],
            ['label' => 'Barang Gadai Saya', 'icon' => 'inventory_2', 'route' => 'user.barang'],
            ['label' => 'Tagihan & Jatuh Tempo', 'icon' => 'receipt_long', 'route' => 'user.tagihan'],
            ['label' => 'Live Chat', 'icon' => 'forum', 'route' => 'user.chat'],
            ['label' => 'Profil & Keamanan', 'icon' => 'shield_person', 'route' => 'user.profil'],
        ];
    }
@endphp

{{--
============================================================
WRAPPER SIDEBAR (MENGATUR RESPONSIVITAS)
Dibungkus dengan div agar saat sidebar melayang (absolute) di mobile,
ukuran tata letak utama tidak berubah dan menyebabkan layout bergeser.
============================================================
--}}
<div x-data="{ 
        // Deteksi apakah pengguna menggunakan perangkat mobile
        isMobile: window.innerWidth < 768,
        
        // Atur sidebar agar otomatis tertutup di mobile, atau ikuti memori penyimpanan di desktop
        isCollapsed: window.innerWidth < 768 ? true : (localStorage.getItem('sidebar-collapsed') === 'true'),
        
        // Fungsi untuk membuka atau menutup sidebar
        toggle() {
            this.isCollapsed = !this.isCollapsed;
            // Hanya simpan preferensi ke memori jika bukan di mobile
            if (!this.isMobile) {
                localStorage.setItem('sidebar-collapsed', this.isCollapsed);
            }
        }
    }" @resize.window="isMobile = window.innerWidth < 768; if(isMobile) isCollapsed = true;"
    class="h-full flex-shrink-0 relative z-50 transition-all duration-300"
    :class="isCollapsed ? 'w-20' : 'w-64 md:w-64 w-20'">

    {{--
    Overlay Hitam:
    Layar gelap yang muncul di belakang sidebar hanya pada versi mobile
    saat sidebar sedang dibuka. Jika diklik, sidebar akan tertutup otomatis.
    --}}
    <div x-show="!isCollapsed && isMobile" x-transition.opacity @click="toggle()"
        class="fixed inset-0 bg-slate-900/50 z-40 md:hidden backdrop-blur-sm"></div>

    {{--
    Elemen Sidebar Utama:
    Di mobile, jika terbuka akan melayang (absolute) di atas konten.
    --}}
    <aside :class="isCollapsed ? 'w-20' : 'w-64 absolute md:relative z-50 shadow-2xl md:shadow-none'"
        class="flex flex-col h-full py-6 bg-gradient-to-b from-white to-slate-100/80 dark:from-slate-950 dark:to-slate-900 font-manrope text-[13px] font-medium transition-all duration-300 group border-r border-slate-200 dark:border-slate-800">

        {{-- Tombol Toggle Buka/Tutup: Selalu terlihat di mobile, dan muncul saat didekati kursor di desktop --}}
        <button @click="toggle()"
            class="absolute -right-3 top-10 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full p-1 shadow-md hover:text-secondary transition-all z-50 opacity-100 md:opacity-0 md:group-hover:opacity-100 cursor-pointer">
            <span class="material-symbols-outlined text-[18px] block transition-transform duration-300"
                :class="isCollapsed ? 'rotate-180' : ''">chevron_left</span>
        </button>

        {{-- Bagian Atas: Logo dan Nama Aplikasi --}}
        <div class="flex items-center gap-3 px-6 mb-8 flex-shrink-0">
            <div
                class="w-8 h-8 bg-secondary rounded-xl flex-shrink-0 flex items-center justify-center text-white shadow-lg">
                <span class="material-symbols-outlined text-[18px]">account_balance</span>
            </div>
            <div x-show="!isCollapsed" x-transition.opacity class="whitespace-nowrap">
                <h1 class="text-[14px] font-extrabold text-slate-900 dark:text-white leading-tight">Portal Zay Cell</h1>
                <p class="text-[8px] uppercase tracking-widest text-on-primary-container opacity-70">{{ $subtitle }}</p>
            </div>
        </div>

        {{-- Bagian Tengah: Daftar Navigasi Menu --}}
        <nav class="flex-1 space-y-1 overflow-y-auto custom-scrollbar">
            @foreach($menuItems as $item)
                @php
                    $isActive = str_starts_with($currentRoute, $item['route']) || $currentRoute === $item['route'];
                @endphp

                <a class="flex items-center gap-3 py-2.5 px-4 rounded-xl mx-3 transition-all duration-300 {{ $isActive ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:translate-x-1' }}"
                    href="{{ route($item['route']) }}" title="{{ $item['label'] }}">
                    <span class="material-symbols-outlined flex-shrink-0">{{ $item['icon'] }}</span>
                    {{-- Teks menu hanya muncul jika sidebar tidak tertutup --}}
                    <span x-show="!isCollapsed" x-transition.opacity class="whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Bagian Bawah: Profil Pengguna (Tombol CTA biru telah dihapus sesuai instruksi) --}}
        <div class="px-4 mt-auto mb-6">

            {{-- Kartu Profil Singkat --}}
            <div
                class="flex items-center gap-3 px-2 py-3 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
                {{-- Inisial Nama Pengguna --}}
                <div
                    class="w-8 h-8 bg-secondary rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-[10px] border-2 border-white shadow-sm uppercase">
                    {{ substr(Auth::user()->nama_lengkap, 0, 2) }}
                </div>

                {{-- Nama Lengkap dan Peran --}}
                <div x-show="!isCollapsed" x-transition.opacity class="overflow-hidden whitespace-nowrap">
                    <p class="text-[11px] font-bold text-slate-900 dark:text-white truncate">
                        {{ Auth::user()->nama_lengkap }}</p>
                    <p class="text-[8px] text-slate-500 uppercase tracking-tighter">{{ $roleLabel }}</p>
                </div>

                {{-- Tombol Logout / Keluar --}}
                <form action="{{ route($logoutRoute) }}" method="POST" class="ml-auto flex-shrink-0"
                    x-show="!isCollapsed" x-transition.opacity>
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors mt-1"
                        title="Keluar">
                        <span class="material-symbols-outlined text-lg">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>

{{-- CSS Tambahan untuk mempercantik scrollbar pada navigasi --}}
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
</style>