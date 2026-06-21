@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto space-y-8">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-sm">
        <a href="{{ route('user.barang') }}" class="text-slate-400 hover:text-blue-600 transition font-bold">Barang Saya</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-black">Ajukan Gadai Baru</span>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden">
            <div class="p-5 md:p-8 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50/50">
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Form Pengajuan Gadai</h2>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Lengkapi data barang jaminan Anda di bawah ini.</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-2xl">description</span>
                </div>
            </div>

            <div class="p-5 md:p-8">
                <form id="formGadai" action="{{ route('gadai.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ Auth::user()->nama_lengkap }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-sm" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Nomor WhatsApp</label>
                            <input type="tel" name="nomor_wa" value="{{ Auth::user()->nomor_wa }}" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-sm" placeholder="+6289xxxx" required oninput="this.value = this.value.replace(/[^0-9+]/g, ''); if(this.value.startsWith('0')) this.value = '+62' + this.value.substring(1); if(this.value.startsWith('62')) this.value = '+' + this.value;">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">NIK KTP (16 Digit)</label>
                        <input type="text" name="nik" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-sm" placeholder="3201xxxxxxxxxxxx" minlength="16" maxlength="16" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Alamat Lengkap</label>
                        <input type="text" name="alamat" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-sm" placeholder="Jl. Contoh No. 123, Kota, Provinsi" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Deskripsi Barang & Kelengkapan</label>
                        <textarea name="deskripsi" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-sm leading-relaxed" placeholder="Contoh: iPhone 14 Pro 256GB, Fullset, Body Mulus 98%, Charger + Box" rows="4" required></textarea>
                    </div>

                    <div class="space-y-3">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Foto KTP (Wajib Asli)</label>
                        <div id="ktpArea" class="group relative bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-4 md:p-5 transition-all hover:border-blue-400 cursor-pointer hover:bg-blue-50/50" onclick="document.getElementById('ktp_input').click()">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center border border-slate-100 shadow-sm shrink-0 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-blue-500 text-2xl">badge</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p id="ktpNamaFile" class="text-sm font-black text-slate-900 truncate">Pilih Foto KTP Anda</p>
                                    <p id="ktpStatus" class="text-[11px] text-slate-500 font-medium mt-0.5">Format JPG/PNG, Maksimal 2MB</p>
                                </div>
                                <input type="file" name="foto_ktp" accept="image/*" class="hidden" id="ktp_input" required onchange="document.getElementById('ktpNamaFile').textContent = this.files[0] ? this.files[0].name : 'Pilih Foto KTP Anda'; document.getElementById('ktpStatus').textContent = this.files[0] ? 'File terpilih' : 'Format JPG/PNG, Maksimal 2MB';">
                                <button type="button" class="hidden md:block bg-white px-5 py-2.5 rounded-xl text-xs font-black shadow-sm border border-slate-100 hover:bg-slate-50 transition-colors uppercase tracking-widest shrink-0 pointer-events-none text-blue-600 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600">Browse</button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Foto Barang (Wajib 3 Foto)</label>
                        <p class="text-[11px] text-slate-500 font-medium mb-2">Pilih 3 foto barang dari sisi yang berbeda (Depan, Samping, Belakang).</p>
                        <div class="grid grid-cols-3 gap-3 md:gap-4">
                            <div onclick="document.getElementById('barang1').click()" id="kotakBarang1" class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-blue-50/50 hover:border-blue-400 transition-all group">
                                <span id="ikonBarang1" class="material-symbols-outlined text-slate-300 text-3xl group-hover:text-blue-500 transition-colors group-hover:scale-110">add_a_photo</span>
                                <span id="labelBarang1" class="text-[10px] md:text-[11px] font-black text-slate-400 uppercase tracking-widest group-hover:text-blue-600">Depan</span>
                                <input type="file" name="foto_barang_1" accept="image/*" id="barang1" class="hidden" required onchange="document.getElementById('labelBarang1').textContent = 'Terpilih'; document.getElementById('ikonBarang1').textContent = 'check_circle'; document.getElementById('ikonBarang1').classList.replace('text-slate-300', 'text-emerald-500'); document.getElementById('ikonBarang1').classList.replace('group-hover:text-blue-500', 'group-hover:text-emerald-600'); document.getElementById('labelBarang1').classList.replace('group-hover:text-blue-600', 'group-hover:text-emerald-600'); document.getElementById('kotakBarang1').classList.add('border-emerald-200', 'bg-emerald-50/30');">
                            </div>
                            <div onclick="document.getElementById('barang2').click()" id="kotakBarang2" class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-blue-50/50 hover:border-blue-400 transition-all group">
                                <span id="ikonBarang2" class="material-symbols-outlined text-slate-300 text-3xl group-hover:text-blue-500 transition-colors group-hover:scale-110">add_a_photo</span>
                                <span id="labelBarang2" class="text-[10px] md:text-[11px] font-black text-slate-400 uppercase tracking-widest group-hover:text-blue-600">Samping</span>
                                <input type="file" name="foto_barang_2" accept="image/*" id="barang2" class="hidden" required onchange="document.getElementById('labelBarang2').textContent = 'Terpilih'; document.getElementById('ikonBarang2').textContent = 'check_circle'; document.getElementById('ikonBarang2').classList.replace('text-slate-300', 'text-emerald-500'); document.getElementById('ikonBarang2').classList.replace('group-hover:text-blue-500', 'group-hover:text-emerald-600'); document.getElementById('labelBarang2').classList.replace('group-hover:text-blue-600', 'group-hover:text-emerald-600'); document.getElementById('kotakBarang2').classList.add('border-emerald-200', 'bg-emerald-50/30');">
                            </div>
                            <div onclick="document.getElementById('barang3').click()" id="kotakBarang3" class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-blue-50/50 hover:border-blue-400 transition-all group">
                                <span id="ikonBarang3" class="material-symbols-outlined text-slate-300 text-3xl group-hover:text-blue-500 transition-colors group-hover:scale-110">add_a_photo</span>
                                <span id="labelBarang3" class="text-[10px] md:text-[11px] font-black text-slate-400 uppercase tracking-widest group-hover:text-blue-600">Belakang</span>
                                <input type="file" name="foto_barang_3" accept="image/*" id="barang3" class="hidden" required onchange="document.getElementById('labelBarang3').textContent = 'Terpilih'; document.getElementById('ikonBarang3').textContent = 'check_circle'; document.getElementById('ikonBarang3').classList.replace('text-slate-300', 'text-emerald-500'); document.getElementById('ikonBarang3').classList.replace('group-hover:text-blue-500', 'group-hover:text-emerald-600'); document.getElementById('labelBarang3').classList.replace('group-hover:text-blue-600', 'group-hover:text-emerald-600'); document.getElementById('kotakBarang3').classList.add('border-emerald-200', 'bg-emerald-50/30');">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex flex-col items-center">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3.5 rounded-xl font-black text-xs sm:text-sm shadow-xl shadow-blue-600/20 hover:bg-blue-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest">
                            Kirim Pengajuan Gadai
                        </button>
                        <p class="text-center text-[9px] text-slate-400 font-bold mt-4 uppercase tracking-widest">Data dijamin aman dan terenkripsi</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
