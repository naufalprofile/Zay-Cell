<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi - #{{ $tagihan->kode_booking }}</title>
    <!-- 
        [KOMENTAR INDO] 
        Menggunakan Laravel Vite untuk memuat file CSS dan JS lokal hasil kompilasi.
        Ini menggantikan script CDN lama agar pencetakan bukti transaksi berjalan 
        lebih cepat dan tidak membutuhkan koneksi internet eksternal untuk CDN.
    -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }

        .font-headline {
            font-family: 'Manrope', sans-serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
                background: white;
            }

            .print-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }

            @page {
                margin: 1.5cm;
            }
        }
    </style>
</head>

<body class="bg-slate-50 p-8">

    {{-- Tombol Navigasi (Hilang saat cetak) --}}
    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('user.tagihan') }}"
            class="flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-colors">
            <span class="material-symbols-outlined">arrow_back</span>
            <span class="font-bold text-sm">Kembali ke Tagihan</span>
        </a>
        <button onclick="window.print()"
            class="px-8 py-3 bg-slate-900 text-white rounded-2xl font-bold text-sm shadow-xl hover:opacity-90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined">print</span>
            Cetak PDF
        </button>
    </div>

    {{-- Kontainer Laporan Utama --}}
    <div class="max-w-4xl mx-auto bg-white p-16 rounded-none shadow-2xl border border-slate-200 print-container">

        {{-- Header Dokumen Resmi --}}
        <header class="flex justify-between items-center border-b-4 border-slate-900 pb-10 mb-10">
            <div class="flex items-center gap-6">
                {{-- Logo Resmi Zay Cell --}}
                <img src="{{ asset('Icons.webp') }}" alt="Logo Zay Cell"
                    class="w-20 h-20 object-contain shadow-sm rounded-xl">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 font-headline tracking-tighter uppercase">Zay Cell</h1>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">Toko Pengajuan Gadai</p>
                </div>
            </div>
            <div class="text-right space-y-1">
                <h2 class="text-lg font-black text-slate-900 uppercase">Bukti Transaksi</h2>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kode Booking</div>
                <p class="text-xl font-black text-blue-600 tracking-wider">#{{ $tagihan->kode_booking }}</p>
            </div>
        </header>

        {{-- Detail Informasi Dokumen --}}
        <div class="flex justify-between mb-10 text-[11px]">
            <div class="space-y-1">
                <p><span class="text-slate-400 font-bold uppercase w-24 inline-block">Nama Nasabah:</span> <span
                        class="font-bold text-slate-900 uppercase">{{ Auth::user()->nama_lengkap }}</span></p>
                <p><span class="text-slate-400 font-bold uppercase w-24 inline-block">Nomor WA:</span> <span
                        class="font-bold text-slate-900">{{ Auth::user()->nomor_wa }}</span></p>
            </div>
            <div class="text-right space-y-1">
                <p><span class="text-slate-400 font-bold uppercase inline-block">Tanggal Cetak:</span> <span
                        class="font-bold text-slate-900">{{ date('d/m/Y H:i') }}</span></p>
                <p><span class="text-slate-400 font-bold uppercase inline-block">Status:</span> <span
                        class="font-black text-slate-900 uppercase">{{ $tagihan->status }}</span></p>
            </div>
        </div>

        {{-- Ringkasan Keuangan --}}
        @php
            $totalTebus = $tagihan->nominal_pinjaman + ($tagihan->nominal_pinjaman * ($tagihan->persentase_bunga ?? 0) / 100);
        @endphp
        <div class="grid grid-cols-4 gap-4 mb-10">
            <div class="p-5 border-2 border-slate-100 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pinjaman</p>
                <p class="text-base md:text-lg font-black text-slate-900">Rp {{ number_format($tagihan->nominal_pinjaman, 0, ',', '.') }}</p>
            </div>
            <div class="p-5 border-2 border-slate-100 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Bunga</p>
                <p class="text-base md:text-lg font-black text-amber-600">{{ $tagihan->persentase_bunga ?? 0 }}%</p>
            </div>
            <div class="p-5 border-2 border-slate-100 rounded-2xl bg-blue-50/30">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Tebus</p>
                <p class="text-base md:text-lg font-black text-blue-600">Rp {{ number_format($totalTebus, 0, ',', '.') }}</p>
            </div>
            <div class="p-5 bg-slate-900 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Jatuh Tempo</p>
                <p class="text-base md:text-lg font-black text-white">{{ $tagihan->tanggal_jatuh_tempo->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Detail Barang --}}
        <div class="border-t border-slate-100 pt-10 mb-10">
            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Rincian Barang Gadai</h3>
            <div class="flex items-start gap-6 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                <div class="w-24 h-24 rounded-xl overflow-hidden bg-white shadow-sm flex-shrink-0">
                    <img src="{{ asset('storage/' . $tagihan->foto_barang_1) }}" class="w-full h-full object-cover" alt="Barang gadai">
                </div>
                <div class="flex-1 space-y-2">
                    <p class="text-lg font-black text-slate-900 uppercase leading-snug">{{ $tagihan->deskripsi_barang }}</p>
                    <div class="grid grid-cols-2 gap-2 text-xs pt-2">
                        <div>
                            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[9px] mb-0.5">Kondisi Barang</span>
                            <span class="font-bold text-slate-700">{{ $tagihan->kondisi_barang }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[9px] mb-0.5">Kelengkapan</span>
                            <span class="font-bold text-slate-700">{{ $tagihan->kelengkapan }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tanda Tangan & Pengesahan --}}
        <div class="mt-20 flex justify-end">
            <div class="text-center w-64">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-16">Nasabah Ybs</p>
                <div class="h-px bg-slate-900 w-full mb-1"></div>
                <p class="text-xs font-black text-slate-900 uppercase">{{ Auth::user()->nama_lengkap }}</p>
                <p class="text-[9px] text-slate-400 font-bold uppercase">Dokumen Resmi</p>
            </div>
        </div>

        {{-- Disclaimer Footer --}}
        <footer class="mt-20 pt-10 text-[9px] text-slate-400 font-medium leading-relaxed border-t border-slate-100">
            <p>* Dokumen ini merupakan bukti transaksi penerimaan pinjaman gadai yang diterbitkan secara elektronik oleh Zay Cell. Nasabah wajib menjaga kerahasiaan dokumen ini. Bukti ini sah dan mengikat sebagai alat bukti pembayaran jika diperlukan.</p>
        </footer>
    </div>

    <script>
        // Dialog cetak otomatis
        window.onload = function () {
            setTimeout(function () {
                window.print();
            }, 800);
        };
    </script>
</body>

</html>
