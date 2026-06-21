{{-- 
============================================================
DASHBOARD UTAMA NASABAH
============================================================
Menampilkan ringkasan status gadai (pinjaman aktif, menunggu penaksiran, barang ditebus).
Ramping & ringkas sesuai request.
--}}
@extends('layouts.nasabah')

@section('content')
    {{-- [KOMENTAR INDO] Container utama — padding dan gap dirampingkan agar tampilan lebih ringkas --}}
    <div class="p-4 md:p-6 space-y-5 max-w-7xl mx-auto">

        {{-- [KOMENTAR INDO] Header dashboard: ucapan selamat datang --}}
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 bg-white/50 backdrop-blur-xl p-4 rounded-xl border border-white shadow-sm">
            <div class="flex flex-col">
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Halo, {{ Auth::user()->nama_lengkap }}!</h2>
                <p class="text-xs text-slate-500 font-medium">Selamat datang kembali di portal Zay Cell. Aset Anda ada di tangan yang aman.</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-xl shadow-sm border border-slate-50">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-black text-xs">
                    {{ substr(Auth::user()->nama_lengkap, 0, 2) }}
                </div>
                <div class="pr-2">
                    <p class="text-xs font-black text-slate-900 uppercase tracking-tighter line-clamp-1">
                        {{ Auth::user()->nama_lengkap }}
                    </p>
                    <span class="text-[9px] text-blue-600 font-bold uppercase tracking-widest">Nasabah Terverifikasi</span>
                </div>
            </div>
        </header>

        {{-- [KOMENTAR INDO] Ringkasan Bento Cards — padding dan border-radius dirampingkan --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            {{-- [KOMENTAR INDO] Card Pinjaman Aktif --}}
            <div class="bg-white p-5 rounded-xl shadow-[0_10px_30px_rgba(9,20,38,0.02)] group relative overflow-hidden border border-slate-50">
                <div class="absolute -right-4 -top-4 text-blue-50 opacity-10 transition-transform duration-500 group-hover:scale-125">
                    <span class="material-symbols-outlined text-8xl">payments</span>
                </div>
                <div class="relative z-10">
                    <span class="text-[9px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-2 block">Pinjaman Aktif</span>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-black text-slate-900 tracking-tighter">
                            Rp {{ number_format($daftarGadai->where('status', 'aktif')->sum('nominal_pinjaman'), 0, ',', '.') }}
                        </h3>
                        <span class="text-[10px] font-bold text-slate-400">/ {{ $daftarGadai->where('status', 'aktif')->count() }} Barang</span>
                    </div>
                    <div class="mt-3 flex items-center text-[9px] font-bold text-slate-400 bg-slate-50 w-fit px-2.5 py-1 rounded-full uppercase tracking-widest">
                        Update hari ini
                    </div>
                </div>
            </div>

            {{-- [KOMENTAR INDO] Card Menunggu Penaksiran --}}
            <div class="bg-white p-5 rounded-xl shadow-[0_10px_30px_rgba(9,20,38,0.02)] group border border-slate-50">
                <span class="text-[9px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-2 block">Menunggu Penaksiran</span>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-3xl font-black text-slate-900 tracking-tighter">
                        {{ $daftarGadai->where('status', 'menunggu')->count() }}
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400">Barang</span>
                </div>
                <div class="mt-3 flex -space-x-2">
                    @foreach($daftarGadai->where('status', 'menunggu')->take(3) as $item)
                        <div class="w-7 h-7 rounded-full bg-slate-100 border-2 border-white overflow-hidden shadow-sm">
                            <img src="{{ asset('storage/' . $item->foto_barang_1) }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                    @if($daftarGadai->where('status', 'menunggu')->count() > 3)
                        <div class="w-7 h-7 rounded-full bg-blue-600 border-2 border-white flex items-center justify-center">
                            <span class="text-[9px] font-bold text-white">+{{ $daftarGadai->where('status', 'menunggu')->count() - 3 }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- [KOMENTAR INDO] Card Barang Ditebus (Selesai) --}}
            <div class="bg-blue-600 p-5 rounded-xl shadow-md relative overflow-hidden text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
                <div class="relative z-10">
                    <span class="text-[9px] font-bold text-white/70 uppercase tracking-[0.2em] mb-2 block text-white/60">Barang Ditebus</span>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-black text-white tracking-tighter">
                            {{ $daftarGadai->where('status', 'lunas')->count() }}
                        </h3>
                        <span class="text-[10px] font-bold text-white/50">Total Selamanya</span>
                    </div>
                    <a href="{{ route('user.gadai.buat') }}" class="mt-4 text-[10px] font-bold text-white flex items-center gap-1 hover:gap-3 transition-all uppercase tracking-wider">
                        Gadai Barang Lagi <span class="material-symbols-outlined text-xs">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- [KOMENTAR INDO] Tabel pengajuan terbaru + sidebar bantuan dirampingkan --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

            {{-- [KOMENTAR INDO] List Pengajuan Terbaru --}}
            <div class="lg:col-span-8 bg-white rounded-xl p-5 shadow-[0_10px_30px_rgba(9,20,38,0.02)] border border-slate-50">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Pengajuan Terbaru</h3>
                    <span class="text-[9px] bg-slate-50 px-2.5 py-1 rounded-full font-bold text-slate-400 uppercase tracking-widest">Real-time Data</span>
                </div>

                @php
                    $pengajuanTerbaru = $daftarGadai->where('status', '!=', 'lunas');
                @endphp

                @if($pengajuanTerbaru->isEmpty())
                    <div class="py-6 text-center space-y-2">
                        <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
                            <span class="material-symbols-outlined text-slate-200 text-2xl">inventory_2</span>
                        </div>
                        <p class="text-slate-400 text-xs font-medium">Belum ada riwayat pengajuan gadai.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                                    <th class="pb-4 px-3">Detail Barang</th>
                                    <th class="pb-4 px-3">Status</th>
                                    <th class="pb-4 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($pengajuanTerbaru as $gadai)
                                    <tr class="gadai-row group hover:bg-slate-50/50 transition-all" data-search="{{ $gadai->deskripsi_barang }} {{ $gadai->kode_booking }} {{ $gadai->status }}">
                                        <td class="py-4 px-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center overflow-hidden shadow-sm shrink-0">
                                                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-black text-slate-900 truncate max-w-[150px]">{{ $gadai->deskripsi_barang }}</p>
                                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">#{{ $gadai->kode_booking }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-3">
                                            @php
                                                $statusConfig = [
                                                    'menunggu' => ['label' => 'PENDING', 'color' => 'bg-amber-50 text-amber-600 border-amber-100'],
                                                    'aktif' => ['label' => 'DIGADAI', 'color' => 'bg-blue-50 text-blue-600 border-blue-100'],
                                                    'lunas' => ['label' => 'LUNAS', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                                    'terlelang' => ['label' => 'TERLELANG', 'color' => 'bg-red-50 text-red-600 border-red-100'],
                                                ][$gadai->status] ?? ['label' => strtoupper($gadai->status), 'color' => 'bg-slate-50 text-slate-600 border-slate-100'];
                                            @endphp
                                            <span class="{{ $statusConfig['color'] }} px-2 py-1 rounded-full text-[8px] font-black uppercase border tracking-widest">
                                                {{ $statusConfig['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-3 text-right">
                                            <a href="{{ route('user.detail', $gadai->id) }}" class="inline-flex items-center justify-center w-8 h-8 bg-slate-900 text-white rounded-lg hover:bg-blue-600 transition shadow-sm group-hover:-translate-y-0.5">
                                                <span class="material-symbols-outlined text-xs">visibility</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- [KOMENTAR INDO] Sidebar: Bantuan & Live Chat --}}
            <div class="lg:col-span-4 space-y-4">
                {{-- [KOMENTAR INDO] Purna Jual Card --}}
                <div class="bg-slate-900 text-white p-5 rounded-xl shadow-md relative overflow-hidden">
                    <div class="absolute bottom-0 right-0 opacity-10 translate-x-1/4 translate-y-1/4">
                        <span class="material-symbols-outlined text-8xl">verified</span>
                    </div>
                    <h4 class="text-base font-black mb-2 tracking-tighter">Purna Jual Aman</h4>
                    <p class="text-xs text-slate-400 mb-3 leading-relaxed font-medium">Barang jaminan Anda diasuransikan sepenuhnya selama masa gadai berlangsung.</p>
                    <div class="flex items-center gap-2 text-[9px] font-black text-blue-400 tracking-wider">
                        <span class="material-symbols-outlined text-xs">security</span>
                        TERPROTEKSI 100%
                    </div>
                </div>

                {{-- [KOMENTAR INDO] Live Chat CTA --}}
                <div class="bg-white p-5 rounded-xl border border-slate-50 shadow-[0_10px_30px_rgba(9,20,38,0.02)]">
                    <div class="flex flex-col items-center text-center space-y-3">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-600 text-2xl font-light">forum</span>
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="font-black text-slate-900 text-sm tracking-tight">Butuh Bantuan?</h4>
                            <p class="text-[8px] text-slate-400 font-bold uppercase tracking-widest">Layanan Live Chat 24/7</p>
                        </div>
                        <p class="text-xs text-slate-500 font-medium leading-relaxed">Punya pertanyaan seputar taksiran harga? Hubungi Admin kami sekarang.</p>

                        {{-- [KOMENTAR INDO] Simulasi Chat --}}
                        <div class="w-full space-y-2 pt-2">
                            <div class="flex justify-end">
                                <div class="bg-blue-600 text-white p-2.5 rounded-xl rounded-tr-none text-[9px] font-bold max-w-[85%] text-left">
                                    Halo Admin, mau tanya status barang saya...
                                </div>
                            </div>
                            <div class="flex justify-start">
                                <div class="bg-slate-100 text-slate-600 p-2.5 rounded-xl rounded-tl-none text-[9px] font-bold max-w-[85%] text-left">
                                    Baik Pak Naufal, tim kami sedang menaksir.
                                </div>
                            </div>
                        </div>

                        {{-- [KOMENTAR INDO] Tombol dialihkan langsung ke route live chat nasabah --}}
                        <a href="{{ route('user.chat') }}" class="w-full text-center bg-slate-900 text-white py-3 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-600 transition-all shadow-md active:scale-95 block">
                            Mulai Chat Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- [KOMENTAR INDO] Script Vanilla JS untuk pencarian instan (real-time) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('globalSearchInput');
            const rows = document.querySelectorAll('.gadai-row');

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const query = e.target.value.toLowerCase();
                    rows.forEach(row => {
                        const text = row.getAttribute('data-search').toLowerCase();
                        if (text.includes(query)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
@endsection