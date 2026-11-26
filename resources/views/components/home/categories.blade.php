@php
    $kategori = [
        [
            'icon' => 'bi-phone',
            'title' => 'Smartphone',
            'description' => 'iPhone, Samsung, Google Pixel, dan seri flagship lainnya.',
            'delay' => 1,
        ],
        [
            'icon' => 'bi-laptop',
            'title' => 'Laptop',
            'description' => 'MacBook, ThinkPad, laptop gaming, dan seri kerja profesional.',
            'delay' => 2,
        ],
        [
            'icon' => 'bi-tablet',
            'title' => 'iPad & Tablet',
            'description' => 'iPad Pro, Air, Mini, serta berbagai tablet Android unggulan.',
            'delay' => 3,
        ],
    ];

    $bunga = [
        ['tenor' => '1 Minggu', 'rate' => '10%'],
        ['tenor' => '2 Minggu', 'rate' => '12%'],
        ['tenor' => '1 Bulan', 'rate' => '15%'],
    ];

    $ketentuan = [
        'Semua jenis Smartphone (iPhone & Android)',
        'Semua jenis Laptop (MacBook & Windows)',
        'Semua jenis iPad & Tablet',
    ];
@endphp

<section class="py-6 sm:py-8 px-4 sm:px-6" id="categories">
    <div class="max-w-4xl mx-auto space-y-4">
        <div data-animate="fade-up" class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-secondary mb-1 font-headline">
                    Barang yang Diterima
                </p>
                <h2 class="text-lg sm:text-xl font-extrabold text-primary tracking-tight font-headline">
                    Kategori Barang
                </h2>
            </div>
            <p class="text-xs text-slate-500">
                Perangkat elektronik pilihan dengan taksiran cepat dan transparan.
            </p>
        </div>

        {{-- Bento Grid 3 kolom ber-border tipis ala Next.js --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white overflow-hidden grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            @foreach ($kategori as $item)
                <x-home.category-card
                    :icon="$item['icon']"
                    :title="$item['title']"
                    :description="$item['description']"
                    :delay="$item['delay']"
                />
            @endforeach
        </div>

        {{-- Accordion Rincian Bunga & Ketentuan --}}
        <div data-animate="fade-up" data-delay="4">
            <details class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                <summary class="flex justify-between items-center px-4 py-3 cursor-pointer list-none hover:bg-slate-50/70 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-secondary flex items-center justify-center shrink-0">
                            <i class="bi bi-info-circle text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-xs sm:text-sm font-bold text-primary">Rincian Bunga & Ketentuan Barang</h4>
                            <p class="text-[11px] text-slate-500">Klik untuk melihat persentase bunga flat dan daftar perangkat.</p>
                        </div>
                    </div>
                    <i class="bi bi-chevron-down text-xs text-slate-400 transition-transform duration-200 group-open:rotate-180"></i>
                </summary>

                <div class="px-4 pb-4 pt-3 border-t border-slate-100 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach ($bunga as $item)
                            <x-home.rate-item :tenor="$item['tenor']" :rate="$item['rate']" />
                        @endforeach
                    </div>

                    <div class="pt-1 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-slate-600">
                        @foreach ($ketentuan as $poin)
                            <span class="inline-flex items-center gap-1.5">
                                <i class="bi bi-check-circle text-secondary text-xs"></i>
                                {{ $poin }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </details>
        </div>
    </div>
</section>
