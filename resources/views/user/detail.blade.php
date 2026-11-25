@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto space-y-8">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-sm">
        <a href="{{ route('user.barang') }}" class="text-slate-400 hover:text-blue-600 transition font-bold">Barang Saya</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-black">Detail #{{ $gadai->kode_booking }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Kolom Kiri: Detil Barang (40%) -->
        <div class="lg:col-span-5 space-y-8">
            {{-- 1. GALERI FOTO BARANG (3 Foto) --}}
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center gap-3">
                    <i class="bi bi-box-seam text-blue-600"></i>
                    <h3 class="font-black text-slate-900 text-sm uppercase tracking-widest">Foto Barang Agunan</h3>
                </div>
                
                {{-- Foto Utama --}}
                <div class="aspect-video w-full bg-slate-100 overflow-hidden group">
                    <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" id="mainImage" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy" decoding="async">
                </div>

                {{-- Thumbnail untuk 3 Foto Barang --}}
                <div class="p-4 grid grid-cols-3 gap-3">
                    <div class="aspect-square rounded-2xl overflow-hidden cursor-pointer border-2 border-blue-600" onclick="changeImage('{{ asset('storage/' . $gadai->foto_barang_1) }}', this)">
                        <img src="{{ asset('storage/' . $gadai->foto_barang_1) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="aspect-square rounded-2xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-blue-200 transition" onclick="changeImage('{{ asset('storage/' . $gadai->foto_barang_2) }}', this)">
                        <img src="{{ asset('storage/' . $gadai->foto_barang_2) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="aspect-square rounded-2xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-blue-200 transition" onclick="changeImage('{{ asset('storage/' . $gadai->foto_barang_3) }}', this)">
                        <img src="{{ asset('storage/' . $gadai->foto_barang_3) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                </div>

                <div class="p-8 pt-4 space-y-6">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 leading-tight mb-2">{{ $gadai->deskripsi_barang }}</h2>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest">{{ $gadai->status }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Taksiran Pinjaman</p>
                            <p class="text-slate-900 font-black">{{ $gadai->nominal_pinjaman ? 'Rp ' . number_format($gadai->nominal_pinjaman, 0, ',', '.') : 'Menunggu Admin' }}</p>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Bunga per Bulan</p>
                            <p class="text-slate-900 font-black">{{ $gadai->persentase_bunga ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. FOTO KTP (Identitas) --}}
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center gap-3">
                    <i class="bi bi-person-vcard text-blue-600"></i>
                    <h3 class="font-black text-slate-900 text-sm uppercase tracking-widest">Identitas Nasabah (KTP)</h3>
                </div>
                <div class="p-4">
                    <div class="aspect-video rounded-3xl overflow-hidden bg-slate-100 border border-slate-50">
                        <img src="{{ asset('storage/' . $gadai->foto_ktp) }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
            
            <script>
                // Fungsi sederhana untuk mengganti foto utama saat thumbnail diklik
                function changeImage(src, el) {
                    document.getElementById('mainImage').src = src;
                    // Reset border semua thumbnail
                    el.parentElement.querySelectorAll('div').forEach(div => {
                        div.classList.remove('border-blue-600');
                        div.classList.add('border-transparent');
                    });
                    // Set border aktif pada thumbnail yang diklik
                    el.classList.remove('border-transparent');
                    el.classList.add('border-blue-600');
                }
            </script>
            
            <!-- Info Tambahan -->
            <div class="bg-blue-600 rounded-[2.5rem] p-8 text-white shadow-xl shadow-blue-200">
                <h4 class="font-bold mb-3 flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Catatan Admin:
                </h4>
                <p class="text-blue-100 text-sm italic">
                    "Silahkan melakukan penawaran harga melalui fitur chat di samping jika taksiran kami belum sesuai. Kami siap melayani tawar-menawar hingga sepakat."
                </p>
            </div>
        </div>

        <!-- Kolom Kanan: Sistem Chat (60%) -->
        <div class="lg:col-span-7 flex flex-col bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden h-[700px]">
            <!-- Header Chat -->
            <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">ZC</div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">Customer Service Zay Cell</h4>
                        <p class="text-[10px] text-green-500 font-bold uppercase">Sedang Online</p>
                    </div>
                </div>
            </div>

            <!-- Pesan Area -->
            <div class="flex-1 overflow-y-auto p-8 space-y-6 scroll-smooth">
                @foreach($riwayatPesan as $pesan)
                    @if($pesan->peran_pengirim === 'nasabah')
                        <!-- Pesan dari Nasabah (Kanan) -->
                        <div class="flex flex-col items-end">
                            <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">{{ Auth::user()->nama_lengkap }} (Saya)</span>
                            <div class="max-w-[80%] bg-blue-600 text-white p-4 rounded-2xl rounded-tr-none shadow-md">
                                @if($pesan->file_gambar)
                                    <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)" loading="lazy" decoding="async">
                                @endif
                                @if($pesan->isi_pesan)
                                    <p class="text-sm leading-relaxed">{{ $pesan->isi_pesan }}</p>
                                @endif
                                <p class="text-[8px] mt-2 opacity-50 text-right">{{ $pesan->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @else
                        <!-- Pesan dari Admin (Kiri) -->
                        <div class="flex flex-col items-start">
                            <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">Admin Zay Cell</span>
                            <div class="max-w-[80%] bg-slate-100 text-slate-800 p-4 rounded-2xl rounded-tl-none border border-slate-200">
                                @if($pesan->file_gambar)
                                    <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)" loading="lazy" decoding="async">
                                @endif
                                @if($pesan->isi_pesan)
                                    <p class="text-sm leading-relaxed font-medium">{{ $pesan->isi_pesan }}</p>
                                @endif
                                <p class="text-[8px] mt-2 text-slate-400">{{ $pesan->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
                
                @if($riwayatPesan->isEmpty())
                <div class="text-center py-20 text-slate-300 italic text-sm">Belum ada percakapan. Kirim pesan pertama untuk bertanya.</div>
                @endif
            </div>

            <!-- Input Area -->
            <div class="p-6 border-t border-slate-50">
                <form action="{{ route('user.pesan', $gadai->id) }}" method="POST" class="flex items-center gap-3">
                    @csrf
                    <input type="text" name="pesan" placeholder="Ketik pesan penawaran atau pertanyaan Anda..." required
                        class="flex-1 bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                    <button type="submit" class="p-4 bg-blue-600 text-white rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
