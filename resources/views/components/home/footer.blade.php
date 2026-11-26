<footer class="border-t border-slate-200/70 bg-white py-6 px-4 sm:px-6 mt-4">
    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 pb-5 border-b border-slate-100">
            <div class="col-span-2 space-y-1.5">
                <div class="font-headline font-extrabold text-primary text-base tracking-tight">Zay Cell</div>
                <p class="text-xs text-slate-500 max-w-xs leading-relaxed">
                    Layanan gadai modern dengan integritas tinggi. Solusi cepat dan aman untuk kebutuhan finansial Anda.
                </p>
            </div>

            <div>
                <h4 class="font-bold text-primary mb-2 text-[11px] uppercase tracking-wider">Layanan</h4>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li><a class="hover:text-secondary transition-colors" href="#categories">Gadai Smartphone</a></li>
                    <li><a class="hover:text-secondary transition-colors" href="#categories">Gadai Laptop</a></li>
                    <li><a class="hover:text-secondary transition-colors" href="#categories">Gadai iPad & Tablet</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-primary mb-2 text-[11px] uppercase tracking-wider">Kontak</h4>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li class="flex items-center gap-2">
                        <i class="bi bi-envelope text-secondary"></i>
                        hello@zaycell.id
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="bi bi-geo-alt text-secondary"></i>
                        Curug, Bogor
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
            <p>© 2026 Zay Cell. Seluruh Hak Cipta Dilindungi.</p>
            <div class="flex items-center gap-3">
                <a href="#about" class="hover:text-slate-600 transition-colors">Tentang</a>
                <a href="#categories" class="hover:text-slate-600 transition-colors">Kategori</a>
                <a href="{{ route('admin.login') }}" class="hover:text-slate-600 transition-colors">Login</a>
            </div>
        </div>
    </div>
</footer>
