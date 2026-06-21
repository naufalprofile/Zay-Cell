<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zay Cell - Solusi Gadai Terpercaya</title>

    <!-- Tailwind & Plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Google Fonts: Manrope & Inter -->
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">

    <!-- Tailwind Kustom Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "background": "#f7f9fb",
                        "secondary": "#0058be",
                        "primary": "#091426",
                        "surface": "#f7f9fb",
                        "on-surface": "#191c1e",
                        "on-surface-variant": "#45474c",
                        "secondary-container": "#2170e4",
                        "on-secondary": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#eceef0",
                        "outline-variant": "#c5c6cd",
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>

    <style>
        /* === PENGATURAN DASAR === */
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Manrope', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
        }

        /* === SMOOTH SCROLL: scroll halus saat klik link anchor (#categories, #about, dll) === */
        html {
            scroll-behavior: smooth;
        }

        /* === ANIMASI SCROLL-REVEAL === */
        /* Sistem animasi yang terinspirasi Framer Motion.
           Cara pakai: tambahkan atribut data-animate="fade-up" pada elemen HTML.
           Elemen akan tersembunyi dulu, lalu muncul saat masuk viewport. */

        /* Kondisi awal: elemen tersembunyi sebelum animasi dijalankan */
        [data-animate] {
            opacity: 0;
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        /* Saat elemen sudah terlihat (class 'terlihat' ditambahkan via JS) */
        [data-animate].terlihat {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }

        /* --- Jenis animasi: muncul dari bawah --- */
        [data-animate="fade-up"] {
            transform: translateY(40px);
        }

        /* --- Jenis animasi: muncul dari kiri --- */
        [data-animate="fade-left"] {
            transform: translateX(-40px);
        }

        /* --- Jenis animasi: muncul dari kanan --- */
        [data-animate="fade-right"] {
            transform: translateX(40px);
        }

        /* --- Jenis animasi: membesar dari 95% --- */
        [data-animate="scale-up"] {
            transform: scale(0.95);
        }

        /* --- Jenis animasi: hanya muncul (tanpa gerak) --- */
        [data-animate="fade-in"] {
            transform: none;
        }

        /* === DELAY BERTAHAP (STAGGER) === */
        /* Untuk membuat elemen anak muncul satu per satu secara berurutan.
           Cara pakai: tambahkan data-delay="1", data-delay="2", dst. */
        [data-delay="1"] {
            transition-delay: 0.1s;
        }

        [data-delay="2"] {
            transition-delay: 0.2s;
        }

        [data-delay="3"] {
            transition-delay: 0.3s;
        }

        [data-delay="4"] {
            transition-delay: 0.4s;
        }

        [data-delay="5"] {
            transition-delay: 0.5s;
        }

        [data-delay="6"] {
            transition-delay: 0.6s;
        }

        [data-delay="7"] {
            transition-delay: 0.7s;
        }

        /* === ANIMASI MENGAMBANG UNTUK KARTU FLOATING === */
        @keyframes mengambang {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .animasi-mengambang {
            animation: mengambang 3s ease-in-out infinite;
        }

        /* === NAVBAR ACTIVE STATE: Indikator link yang sedang aktif === */
        .nav-link.active {
            color: #0058be !important;
            /* Biru secondary */
            font-weight: 700 !important;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2.5px;
            background-color: #0058be;
            border-radius: 99px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                width: 0;
                opacity: 0;
            }

            to {
                width: 100%;
                opacity: 1;
            }
        }

        /* === BACK TO TOP BUTTON: Floating button style === */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.8);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            width: 50px;
            height: 50px;
            background-color: #0058be;
            /* Secondary blue */
            color: white;
            border-radius: 99px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 88, 190, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        #backToTop.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        #backToTop:hover {
            background-color: #004494;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 88, 190, 0.4);
        }
    </style>
</head>

<body class="text-slate-800">

    <!-- Navbar Komponen -->
    <x-navbar />

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer: bisa di-override oleh halaman child via @section('footer') -->
    @section('footer')
    <footer class="border-t border-slate-200 py-8 bg-white">
        <div class="container mx-auto px-6 text-center text-slate-500">
            <p>&copy; 2026 Zay Cell Seluruh Hak Cipta Dilindungi</p>
        </div>
    </footer>
    @show

    <!-- Tombol Back to Top (Melayang) -->
    <button id="backToTop" title="Kembali ke Atas">
        <span class="material-symbols-outlined">arrow_upward</span>
    </button>
    <!-- ============================================================ -->
    <!-- SCRIPT ANIMASI: Intersection Observer + Smooth Scroll        -->
    <!-- Script ini reusable untuk seluruh halaman yang menggunakan    -->
    <!-- atribut data-animate pada elemen HTML                        -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // === 1. INTERSECTION OBSERVER: ANIMASI SCROLL-REVEAL ===
            // Observer ini mengawasi setiap elemen yang punya atribut [data-animate].
            // Saat elemen masuk ke area pandang (viewport), class 'terlihat' ditambahkan.
            // Fungsi ini mirip seperti Framer Motion "whileInView".

            const pengamatAnimasi = new IntersectionObserver(function (daftarEntri) {
                daftarEntri.forEach(function (entri) {
                    // Jika elemen sudah terlihat di viewport (minimal 15% terlihat)
                    if (entri.isIntersecting) {
                        // Tambahkan class 'terlihat' untuk memicu animasi CSS
                        entri.target.classList.add('terlihat');
                        // Berhenti mengamati elemen ini (animasi hanya 1x, tidak berulang)
                        pengamatAnimasi.unobserve(entri.target);
                    }
                });
            }, {
                // threshold: 0.15 = animasi dipicu saat 15% elemen terlihat
                threshold: 0.15,
                // rootMargin: sedikit offset agar animasi mulai sebelum elemen tepat di viewport
                rootMargin: '0px 0px -40px 0px'
            });

            // Cari semua elemen yang punya atribut data-animate, lalu mulai amati
            const semuaElemenAnimasi = document.querySelectorAll('[data-animate]');
            semuaElemenAnimasi.forEach(function (elemen) {
                pengamatAnimasi.observe(elemen);
            });


            // === 2. SMOOTH SCROLL DENGAN OFFSET NAVBAR ===
            // Saat user klik link anchor (contoh: href="#categories"),
            // halaman akan scroll halus ke section tujuan, dengan kompensasi
            // tinggi navbar fixed (80px) supaya konten tidak tertutup.

            const semuaLinkAnchor = document.querySelectorAll('a[href^="#"]');
            semuaLinkAnchor.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    // Ambil ID target dari href (contoh: "#ajukan" → "ajukan")
                    const idTarget = this.getAttribute('href');
                    // Pastikan href bukan hanya "#" saja
                    if (idTarget && idTarget !== '#') {
                        const elemenTarget = document.querySelector(idTarget);
                        if (elemenTarget) {
                            // Cegah scroll bawaan browser
                            e.preventDefault();
                            // Hitung posisi scroll: posisi elemen - tinggi navbar (80px) - jarak atas (20px)
                            const posisiAtas = elemenTarget.getBoundingClientRect().top + window.pageYOffset - 100;
                            // Scroll halus ke posisi yang dihitung
                            window.scrollTo({
                                top: posisiAtas,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });


            // === 3. NAVBAR ACTIVE STATE & SCROLL SPY ===
            // Mengatur link mana yang aktif berdasarkan posisi scroll (Scroll Spy)
            // atau berdasarkan klik manual.

            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('section[id]'); // Hanya section yang punya ID

            function perbaruiStateNavbar() {
                let idAktif = '';
                const scrollPosisi = window.pageYOffset || document.documentElement.scrollTop;

                // Jika di paling atas (Hero area), maka Beranda yang aktif
                if (scrollPosisi < 300) {
                    idAktif = '/';
                } else {
                    // Cek section mana yang sedang berada di area pandang
                    sections.forEach(section => {
                        const sectionTop = section.offsetTop - 150;
                        const sectionHeight = section.offsetHeight;
                        if (scrollPosisi >= sectionTop && scrollPosisi < sectionTop + sectionHeight) {
                            idAktif = '#' + section.getAttribute('id');
                        }
                    });
                }

                // Update class active pada semua link
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === idAktif) {
                        link.classList.add('active');
                    }
                });
            }

            // Jalankan saat scroll dan saat halaman pertama kali dimuat
            window.addEventListener('scroll', perbaruiStateNavbar);
            perbaruiStateNavbar();

            // Tambahkan respon instan saat diklik (sebelum target tercapai)
            navLinks.forEach(link => {
                link.addEventListener('click', function () {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // === 4. BACK TO TOP BUTTON LOGIC ===
            const btnBackToTop = document.getElementById('backToTop');

            // Tampilkan tombol jika scroll > 400px
            window.addEventListener('scroll', function () {
                if (window.pageYOffset > 400) {
                    btnBackToTop.classList.add('show');
                } else {
                    btnBackToTop.classList.remove('show');
                }
            });

            // Scroll ke atas saat diklik
            btnBackToTop.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

        });
    </script>

</body>

</html>