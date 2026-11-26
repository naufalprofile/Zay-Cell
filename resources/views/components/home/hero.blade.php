<section class="relative pt-24 sm:pt-28 pb-8 px-4 sm:px-6 overflow-hidden">
    {{-- Latar grid halus bergaya Next.js (100% CSS lokal) --}}
    <div class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(to_right,#e2e8f080_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f080_1px,transparent_1px)] bg-[size:36px_36px] [mask-image:radial-gradient(ellipse_75%_60%_at_50%_20%,#000_55%,transparent_100%)]"></div>

    <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
        {{-- Kolom Kiri: Teks & CTA --}}
        <div class="lg:col-span-7 space-y-3.5 text-left">
            <div data-animate="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/90 border border-slate-200/80 shadow-[0_1px_2px_rgba(15,23,42,0.04)] text-[11px] font-semibold text-slate-600">
                    <span class="text-secondary font-bold">Zay Cell</span>
                    <span class="text-slate-300">·</span>
                    <span>Berdiri Sejak 2015</span>
                </span>
            </div>

            <h1 data-animate="fade-up" data-delay="1"
                class="text-3xl sm:text-4xl lg:text-[2.5rem] font-extrabold text-primary leading-[1.08] tracking-[-0.03em] font-headline">
                Solusi Gadai Elektronik <span class="text-secondary">Terpercaya.</span>
            </h1>

            <p data-animate="fade-up" data-delay="2"
                class="text-xs sm:text-sm text-slate-500 max-w-md leading-relaxed font-body">
                Proses transparan, taksiran kompetitif, dan penyimpanan aman berstandar tinggi untuk smartphone, laptop, maupun tablet Anda.
            </p>

            <div data-animate="fade-up" data-delay="3" class="flex flex-wrap items-center gap-2.5 pt-1">
                <a href="{{ route('user.gadai.buat') }}"
                    class="bg-primary hover:bg-secondary text-white px-4 py-2.5 rounded-lg font-semibold inline-flex items-center gap-2 text-xs sm:text-sm transition-colors shadow-sm">
                    Mulai Ajukan Gadai
                    <i class="bi bi-arrow-right text-xs"></i>
                </a>
                <a href="#categories"
                    class="bg-white px-4 py-2.5 rounded-lg border border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50 font-semibold text-xs sm:text-sm transition-colors">
                    Lihat Kategori
                </a>
            </div>
        </div>

        {{-- Kolom Kanan: Frame Showcase Foto Gerai bergaya Next.js --}}
        <div class="lg:col-span-5" data-animate="fade-right" data-delay="2">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-1.5 shadow-[0_16px_40px_-15px_rgba(15,23,42,0.09)] max-w-sm mx-auto lg:max-w-none">
                <div class="rounded-xl overflow-hidden bg-slate-100 aspect-[4/3] relative">
                    <img class="w-full h-full object-cover"
                        src="{{ asset('home/welcome2.jpeg') }}"
                        alt="Gerai Zay Cell"
                        loading="eager">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent px-3.5 py-2.5 flex items-center justify-between">
                        <div class="flex items-center gap-1.5 text-white text-[11px] font-semibold">
                            <i class="bi bi-patch-check-fill text-blue-400"></i>
                            <span>Taksiran Tinggi & Transparan</span>
                        </div>
                        <span class="text-[10px] text-slate-200 font-medium">Curug, Bogor</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
