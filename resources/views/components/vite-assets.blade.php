{{--
Komponen reusable untuk memuat aset CSS, JS, dan preload font Bootstrap Icons lokal dari Vite.
Menjamin ikon tampil instan sejak load pertama (~134 KB) tanpa CDN/DNS eksternal.
--}}
@if (!\Illuminate\Support\Facades\Vite::isRunningHot())
    <link rel="preload" as="font" type="font/woff2"
        href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/bootstrap-icons/font/fonts/bootstrap-icons.woff2') }}"
        crossorigin>
@endif
@vite(['resources/css/app.css', 'resources/js/app.js'])