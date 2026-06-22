<!-- TopNavBar -->
<nav
    class="fixed top-0 w-full z-50 bg-slate-50/70 backdrop-blur-xl flex justify-between items-center px-8 h-20 max-w-full shadow-[0_20px_40px_rgba(9,20,38,0.05)]">
    <!-- Logo: menggunakan gambar dari public/Icons.webp -->
    <a href="/" class="shrink-0">
        <img src="/Icons.webp" alt="Zay Cell" class="h-16 w-auto object-contain">
    </a>

    <!-- Menu Lingt (Desktop) -->
    <div class="hidden md:flex items-center gap-8 text-sm">
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="/">Beranda</a>
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="#about">Tentang</a>
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="#categories">Kategori</a>
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="#ajukan">Ajukan Gadai</a>

        @auth
            <!-- Dashboard Link (Login State) -->
            <a class="text-slate-600 hover:text-slate-900 transition-colors font-medium"
                href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                Dashboard
            </a>
            <!-- Logout Link -->
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="text-slate-600 hover:text-red-600 transition-colors font-medium">Keluar</button>
            </form>
        @else
            {{-- Guest: tidak tampilkan link apapun di menu --}}
        @endauth
    </div>

    <!-- Tombol Login / Dashboard (sisi kanan navbar) -->
    <div class="flex items-center gap-4">
        @auth
            {{-- 
                [KOMENTAR INDO] 
                Jika nasabah/admin sudah login, tampilkan tombol ke Dashboard.
                Tombol diperkecil ukurannya dengan mengubah padding ke px-4 py-1.5 dan ukuran teks ke text-xs.
            --}}
            <a class="bg-gradient-to-br from-secondary to-secondary-container text-white px-4 py-1.5 rounded-full font-bold shadow-sm hover:opacity-90 transition-all scale-95 md:scale-100 text-xs flex items-center gap-1.5"
                href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                <span class="material-symbols-outlined text-base">dashboard</span>
                Dashboard
            </a>
        @else
            {{-- 
                [KOMENTAR INDO] 
                Jika belum login, tampilkan tombol Login.
                Tombol diperkecil ukurannya dengan mengubah padding ke px-4 py-1.5 dan ukuran teks ke text-xs.
            --}}
            <a class="bg-gradient-to-br from-secondary to-secondary-container text-white px-4 py-1.5 rounded-full font-bold shadow-sm hover:opacity-90 transition-all scale-95 md:scale-100 text-xs flex items-center gap-1.5"
                href="{{ route('admin.login') }}">
                <span class="material-symbols-outlined text-base">login</span>
                Login
            </a>
        @endauth
    </div>
</nav>