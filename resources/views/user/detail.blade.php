@extends('layouts.nasabah')

@section('content')
@php
    $pemilik = $gadai->pemilik ?? Auth::user();
    $fotoBarangList = array_filter([
        $gadai->foto_barang_1,
        $gadai->foto_barang_2,
        $gadai->foto_barang_3,
    ]);
    $infoPengajuan = [
        ['icon' => 'bi-person', 'label' => 'Nama Lengkap', 'value' => $pemilik->nama_lengkap ?? '-', 'full' => false],
        ['icon' => 'bi-telephone', 'label' => 'Nomor WhatsApp', 'value' => $pemilik->nomor_wa ?? '-', 'full' => false],
        ['icon' => 'bi-geo-alt', 'label' => 'Alamat Lengkap', 'value' => $gadai->alamat ?? '-', 'full' => true],
    ];
@endphp

<div class="p-4 md:p-5 max-w-5xl mx-auto space-y-3.5">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-xs">
        <a href="{{ route('user.barang') }}" class="text-slate-400 hover:text-blue-600 transition font-bold">Barang Saya</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-black">Detail #{{ $gadai->kode_booking }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        <!-- Kolom Kiri: Galeri, Deskripsi Barang & Taksiran -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-box-seam text-blue-600 text-sm"></i>
                        <h3 class="font-black text-slate-900 text-xs uppercase tracking-widest">Foto & Detail Barang</h3>
                    </div>
                    <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest">{{ $gadai->status }}</span>
                </div>

                {{-- Foto Utama --}}
                <div class="h-44 sm:h-52 w-full bg-slate-100 overflow-hidden group">
                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" id="mainImage"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                </div>

                {{-- Thumbnail 3 Foto Barang --}}
                <div class="p-3 grid grid-cols-3 gap-2">
                    @foreach ($fotoBarangList as $index => $fotoPath)
                        <div class="h-14 sm:h-16 rounded-xl overflow-hidden cursor-pointer border-2 {{ $index === 0 ? 'border-blue-600' : 'border-transparent hover:border-blue-200' }} transition"
                             onclick="changeImage('{{ asset('storage/' . $fotoPath) }}', this)">
                            <img src="{{ asset('storage/' . $fotoPath) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                        </div>
                    @endforeach
                </div>

                <div class="p-4 pt-1 space-y-3">
                    {{-- Deskripsi Barang Gadai --}}
                    <div class="bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                        <p class="text-[9px] font-bold uppercase tracking-widest text-slate-400 mb-1">Deskripsi Barang & Kelengkapan</p>
                        <p class="text-xs sm:text-sm font-bold text-slate-900 leading-relaxed">{{ $gadai->deskripsi_barang }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <p class="text-[9px] text-slate-400 font-bold uppercase mb-0.5">Taksiran Pinjaman</p>
                            <p class="text-xs sm:text-sm text-slate-900 font-black">{{ $gadai->nominal_pinjaman ? 'Rp ' . number_format($gadai->nominal_pinjaman, 0, ',', '.') : 'Menunggu Admin' }}</p>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-100 text-center">
                            <p class="text-[9px] text-slate-400 font-bold uppercase mb-0.5">Bunga per Bulan</p>
                            <p class="text-xs sm:text-sm text-slate-900 font-black">{{ $gadai->persentase_bunga ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Data Pemohon, KTP & Catatan Admin -->
        <div class="lg:col-span-5 space-y-3.5">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-person-lines-fill text-blue-600 text-sm"></i>
                    <h3 class="font-black text-slate-900 text-xs uppercase tracking-widest">Data Nasabah</h3>
                </div>
                <div class="p-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach ($infoPengajuan as $info)
                        <x-detail-info-row
                            :icon="$info['icon']"
                            :label="$info['label']"
                            :value="$info['value']"
                            :full="$info['full']"
                        />
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 border-b border-slate-100 flex items-center gap-2">
                    <i class="bi bi-person-vcard text-blue-600 text-sm"></i>
                    <h3 class="font-black text-slate-900 text-xs uppercase tracking-widest">Identitas Nasabah (KTP)</h3>
                </div>
                <div class="p-3">
                    <div class="h-36 rounded-xl overflow-hidden bg-slate-100 border border-slate-100">
                        <img src="{{ asset('storage/' . $gadai->foto_ktp) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>

            <div class="bg-blue-600 rounded-2xl p-3.5 text-white shadow-md shadow-blue-200/60">
                <h4 class="font-bold text-xs mb-1 flex items-center gap-1.5">
                    <i class="bi bi-info-circle text-sm"></i>
                    Catatan Admin:
                </h4>
                <p class="text-blue-100 text-[11px] leading-relaxed italic">
                    "Silahkan melakukan penawaran harga melalui menu Live Chat jika taksiran kami belum sesuai. Kami siap melayani tawar-menawar hingga sepakat."
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function changeImage(src, el) {
        document.getElementById('mainImage').src = src;
        el.parentElement.querySelectorAll('div').forEach(div => {
            div.classList.remove('border-blue-600');
            div.classList.add('border-transparent');
        });
        el.classList.remove('border-transparent');
        el.classList.add('border-blue-600');
    }
</script>
@endsection
