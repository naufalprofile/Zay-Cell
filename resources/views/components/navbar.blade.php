<!-- TopNavBar -->
<nav
    class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-6 h-16">
    <div class="max-w-4xl mx-auto h-full flex justify-between items-center">
    <!-- Logo: menggunakan gambar dari public/Icons.webp -->
    <a href="/" class="shrink-0">
        <img src="/Icons.webp" alt="Zay Cell" class="h-12 w-auto object-contain" loading="lazy" decoding="async">
    </a>

    <!-- Menu Lingt (Desktop) -->
    <div class="hidden md:flex items-center gap-8 text-sm">
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="/">Beranda</a>
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="#about">Tentang</a>
        <a class="nav-link text-slate-600 hover:text-slate-900 transition-colors font-medium relative py-1"
            href="#categories">Kategori</a>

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
            Jika nasabah/admin sudah login, tampilkan tombol ke Dashboard.
            Tombol diperkecil ukurannya dengan mengubah padding ke px-4 py-1.5 dan ukuran teks ke text-xs.
            --}}
            <a class="bg-gradient-to-br from-secondary to-secondary-container text-white px-4 py-1.5 rounded-full font-bold shadow-sm hover:opacity-90 transition-all scale-95 md:scale-100 text-xs flex items-center gap-1.5"
                href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                <i class="bi bi-grid-1x2 text-base"></i>
                Dashboard
            </a>
        @else
            <div class="flex items-center gap-2 sm:gap-3">
                <a class="text-secondary hover:text-accent px-3 py-1.5 rounded-full font-bold transition-colors text-xs"
                    href="{{ route('auth.register') }}">
                    Daftar
                </a>
                <a class="bg-gradient-to-br from-secondary to-secondary-container text-white px-4 py-1.5 rounded-full font-bold shadow-sm hover:opacity-90 transition-all scale-95 md:scale-100 text-xs flex items-center gap-1.5"
                    href="{{ route('admin.login') }}">
                    <i class="bi bi-box-arrow-in-right text-base"></i>
                    Login
                </a>
            </div>
        @endauth
    </div>
    </div>
</nav>