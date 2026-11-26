@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-5 max-w-5xl mx-auto space-y-4">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-xs">
        <a href="{{ route('user.barang') }}" class="text-slate-400 hover:text-blue-600 transition font-bold">Barang Saya</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-black">Ajukan Gadai Baru</span>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/40 border border-slate-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 bg-slate-50/50">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight">Form Pengajuan Gadai</h2>
                    <p class="text-xs text-slate-500 mt-0.5 font-medium">Lengkapi data barang jaminan Anda di bawah ini.</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                    <i class="bi bi-file-text text-lg"></i>
                </div>
            </div>

            <div class="p-4 md:p-6">
                <form id="formGadai" action="{{ route('gadai.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ Auth::user()->nama_lengkap }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200/70 rounded-xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-xs sm:text-sm"
                                placeholder="Nama Lengkap" required>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Nomor WhatsApp</label>
                            <input type="tel" name="nomor_wa" value="{{ Auth::user()->nomor_wa }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200/70 rounded-xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-xs sm:text-sm"
                                placeholder="+6289xxxx" required oninput="normalisasiNomorWaInput(this)">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">NIK KTP (16 Digit)</label>
                            <input type="text" name="nik"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200/70 rounded-xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-xs sm:text-sm"
                                placeholder="3201xxxxxxxxxxxx" minlength="16" maxlength="16" required>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Alamat Lengkap</label>
                            <input type="text" name="alamat"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200/70 rounded-xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-xs sm:text-sm"
                                placeholder="Jl. Contoh No. 123, Kota" required>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Deskripsi Barang & Kelengkapan</label>
                        <textarea name="deskripsi"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200/70 rounded-xl focus:ring-2 focus:ring-blue-500/30 transition-all font-bold text-slate-900 text-xs sm:text-sm leading-relaxed"
                            placeholder="Contoh: iPhone 14 Pro 256GB, Fullset, Body Mulus 98%, Charger + Box" rows="3" required></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto KTP (Wajib Asli)</label>
                        <div id="ktpArea"
                            class="group relative bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl p-3.5 transition-all hover:border-blue-400 cursor-pointer hover:bg-blue-50/50"
                            onclick="document.getElementById('ktp_input').click()">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center border border-slate-100 shadow-sm shrink-0">
                                    <i class="bi bi-person-vcard text-blue-500 text-xl"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p id="ktpNamaFile" class="text-xs sm:text-sm font-black text-slate-900 truncate">Pilih Foto KTP Anda</p>
                                    <p id="ktpStatus" class="text-[11px] text-slate-500 font-medium">Format JPG/PNG, Maksimal 2MB</p>
                                </div>
                                <input type="file" name="foto_ktp" accept="image/*" class="hidden" id="ktp_input" required
                                    onchange="document.getElementById('ktpNamaFile').textContent = this.files[0] ? this.files[0].name : 'Pilih Foto KTP Anda'; document.getElementById('ktpStatus').textContent = this.files[0] ? 'File terpilih' : 'Format JPG/PNG, Maksimal 2MB';">
                                <button type="button"
                                    class="hidden sm:block bg-white px-4 py-2 rounded-lg text-[11px] font-black shadow-sm border border-slate-200 uppercase tracking-wider shrink-0 pointer-events-none text-blue-600 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-colors">
                                    Browse
                                </button>
                            </div>
                        </div>
                    </div>

                    @php
                        $slotFotoBarang = [
                            ['idx' => 1, 'name' => 'foto_barang_1', 'label' => 'Depan'],
                            ['idx' => 2, 'name' => 'foto_barang_2', 'label' => 'Samping'],
                            ['idx' => 3, 'name' => 'foto_barang_3', 'label' => 'Belakang'],
                        ];
                    @endphp

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto Barang (Wajib 3 Foto)</label>
                        <p class="text-[11px] text-slate-500 font-medium">Pilih 3 foto barang dari sisi yang berbeda (Depan, Samping, Belakang).</p>
                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3 pt-1">
                            @foreach ($slotFotoBarang as $slot)
                                <div onclick="document.getElementById('barang{{ $slot['idx'] }}').click()"
                                    id="kotakBarang{{ $slot['idx'] }}"
                                    class="relative h-24 sm:h-28 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center gap-1.5 cursor-pointer hover:bg-blue-50/50 hover:border-blue-400 transition-all group overflow-hidden">
                                    <img id="previewBarang{{ $slot['idx'] }}" src="" alt="Preview {{ $slot['label'] }}"
                                        class="hidden w-full h-full object-cover">
                                    <span id="badgeBarang{{ $slot['idx'] }}"
                                        class="hidden absolute top-1.5 right-1.5 w-5 h-5 rounded-full bg-emerald-500 text-white items-center justify-center shadow">
                                        <i class="bi bi-check-lg text-xs"></i>
                                    </span>
                                    <i id="ikonBarang{{ $slot['idx'] }}" class="bi bi-camera text-slate-300 text-2xl group-hover:text-blue-500 transition-colors"></i>
                                    <span id="labelBarang{{ $slot['idx'] }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-blue-600">{{ $slot['label'] }}</span>
                                    <input type="file" name="{{ $slot['name'] }}" accept="image/*" id="barang{{ $slot['idx'] }}" class="hidden" required
                                        onchange="previewFotoBarang(this, {{ $slot['idx'] }})">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col items-center">
                        <button type="submit"
                            class="w-full sm:w-auto bg-blue-600 text-white px-7 py-2.5 rounded-xl font-black text-xs shadow-lg shadow-blue-600/20 hover:bg-blue-700 transition-all uppercase tracking-widest">
                            Kirim Pengajuan Gadai
                        </button>
                        <p class="text-center text-[9px] text-slate-400 font-bold mt-2.5 uppercase tracking-widest">Data dijamin aman dan terenkripsi</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewFotoBarang(input, idx) {
        const file = input.files && input.files[0];
        const preview = document.getElementById('previewBarang' + idx);
        const icon = document.getElementById('ikonBarang' + idx);
        const label = document.getElementById('labelBarang' + idx);
        const badge = document.getElementById('badgeBarang' + idx);
        const kotak = document.getElementById('kotakBarang' + idx);

        if (!file) return;

        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
        }

        const url = URL.createObjectURL(file);
        preview.dataset.objectUrl = url;
        preview.src = url;
        preview.classList.remove('hidden');

        icon.classList.add('hidden');
        label.classList.add('hidden');
        badge.classList.remove('hidden');
        badge.classList.add('flex');

        kotak.classList.remove('border-dashed', 'border-slate-200', 'bg-slate-50');
        kotak.classList.add('border-solid', 'border-emerald-400');
    }
</script>
@endsection
