<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Riwayat Transaksi - Zay Cell</title>
    <!-- 
        [KOMENTAR INDO] 
        Menggunakan Laravel Vite untuk memuat file CSS dan JS lokal hasil kompilasi.
        Ini menggantikan script CDN lama agar pencetakan riwayat laporan transaksi 
        berjalan dengan cepat tanpa bergantung pada koneksi internet ke CDN.
    -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@800&display=swap"
        rel="stylesheet">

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

        .table-border th,
        .table-border td {
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body class="bg-slate-50 p-8">

    {{-- Tombol Navigasi (Hilang saat cetak) --}}
    <div class="max-w-6xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('admin.riwayat') }}"
            class="flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-colors">
            <span class="material-symbols-outlined">arrow_back</span>
            <span class="font-bold text-sm">Kembali ke Dashboard</span>
        </a>
        <button onclick="window.print()"
            class="px-8 py-3 bg-slate-900 text-white rounded-2xl font-bold text-sm shadow-xl hover:opacity-90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined">print</span>
            Cetak Dokumen
        </button>
    </div>

    {{-- Kontainer Laporan Utama --}}
    <div
        class="max-w-6xl mx-auto bg-white p-16 rounded-none shadow-2xl border border-slate-200 print-container min-h-[29.7cm]">

        {{-- Header Dokumen Resmi --}}
        <header class="flex justify-between items-center border-b-4 border-slate-900 pb-10 mb-10">
            <div class="flex items-center gap-6">
                {{-- Logo Resmi Zay Cell --}}
                <img src="{{ asset('Icons.webp') }}" alt="Logo Zay Cell"
                    class="w-20 h-20 object-contain shadow-sm rounded-xl">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 font-headline tracking-tighter uppercase">Zay Cell
                    </h1>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">Toko Pengajuan Gadai</p>
                </div>
            </div>
            <div class="text-right space-y-1">
                <h2 class="text-lg font-black text-slate-900">LAPORAN TRANSAKSI</h2>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Periode Laporan</div>
                <p class="text-sm font-black text-blue-600">
                    {{ request('tanggal') ? \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('l, d F Y') : 'Semua Riwayat' }}
                </p>
            </div>
        </header>

        {{-- Detail Informasi Dokumen --}}
        <div class="flex justify-between mb-10 text-[11px]">
            <div class="space-y-1">
                <p><span class="text-slate-400 font-bold uppercase w-24 inline-block">Dicetak Oleh:</span> <span
                        class="font-bold text-slate-900">{{ Auth::user()->nama_lengkap }}</span></p>
                <p><span class="text-slate-400 font-bold uppercase w-24 inline-block">ID Laporan:</span> <span
                        class="font-bold text-slate-900">RP/{{ date('Ymd') }}/{{ rand(100, 999) }}</span></p>
            </div>
            <div class="text-right space-y-1">
                <p><span class="text-slate-400 font-bold uppercase inline-block">Tanggal Cetak:</span> <span
                        class="font-bold text-slate-900">{{ date('d/m/Y H:i') }}</span></p>
                <p><span class="text-slate-400 font-bold uppercase inline-block">Halaman:</span> <span
                        class="font-bold text-slate-900">1 / 1</span></p>
            </div>
        </div>

        {{-- Ringkasan Keuangan Laporan --}}
        <div class="grid grid-cols-4 gap-4 mb-10">
            <div class="p-5 border-2 border-slate-100 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Transaksi</p>
                <p class="text-lg font-black text-slate-900">{{ $daftarRiwayat->count() }} Item</p>
            </div>
            <div class="p-5 border-2 border-slate-100 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Lunas</p>
                <p class="text-lg font-black text-emerald-600">{{ $daftarRiwayat->where('status', 'lunas')->count() }}
                    Item</p>
            </div>
            <div class="p-5 border-2 border-slate-100 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Lelang</p>
                <p class="text-lg font-black text-red-600">{{ $daftarRiwayat->where('status', 'terlelang')->count() }}
                    Item</p>
            </div>
            <div class="p-5 bg-slate-900 rounded-2xl">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Perputaran</p>
                <p class="text-lg font-black text-white">Rp
                    {{ number_format($daftarRiwayat->sum('nominal_pinjaman'), 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Tabel Rincian Transaksi --}}
        <table class="w-full text-left table-border border-collapse">
            <thead>
                <tr class="bg-slate-50 text-[10px] font-black text-slate-900 uppercase tracking-widest">
                    <th class="py-4 px-4">No.</th>
                    <th class="py-4 px-4">Waktu Transaksi</th>
                    <th class="py-4 px-4">Nama Nasabah</th>
                    <th class="py-4 px-4">Detail Barang & ID</th>
                    <th class="py-4 px-4">Nominal Pinjaman</th>
                    <th class="py-4 px-4">Status Akhir</th>
                </tr>
            </thead>
            <tbody class="text-[11px]">
                @forelse($daftarRiwayat as $index => $riwayat)
                    <tr class="border-b border-slate-100">
                        <td class="py-4 px-4 font-bold text-slate-400">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 font-bold">{{ $riwayat->updated_at->format('d/m/Y H:i') }}</td>
                        <td class="py-4 px-4 font-black uppercase text-slate-900">
                            {{ $riwayat->pemilik->nama_lengkap ?? '-' }}
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-bold text-slate-900">{{ $riwayat->deskripsi_barang }}</p>
                            <p class="text-[9px] text-blue-600 font-bold italic">#{{ $riwayat->kode_booking }}</p>
                        </td>
                        <td class="py-4 px-4 font-black">Rp {{ number_format($riwayat->nominal_pinjaman, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4">
                            <span
                                class="font-black uppercase {{ $riwayat->status === 'lunas' ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $riwayat->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center text-slate-400 font-bold italic">Tidak ada data transaksi
                            ditemukan untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Tanda Tangan & Pengesahan --}}
        <div class="mt-20 flex justify-end">
            <div class="text-center w-64">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-16">Admin Operasional</p>
                <div class="h-px bg-slate-900 w-full mb-1"></div>
                <p class="text-xs font-black text-slate-900 uppercase">Zay Cell</p>
                <p class="text-[9px] text-slate-400 font-bold uppercase">Portal Digital Certified</p>
            </div>
        </div>

        {{-- Disclaimer Footer --}}
        <footer
            class="mt-auto pt-16 text-[9px] text-slate-400 font-medium leading-relaxed border-t border-slate-50 mt-20">
            <p>* Dokumen ini merupakan bukti transaksi resmi yang dihasilkan secara elektronik oleh sistem Zay Cell.
                Segala bentuk manipulasi data pada dokumen ini adalah tindakan ilegal. Harap simpan dokumen ini sebagai
                referensi resmi transaksi Anda.</p>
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