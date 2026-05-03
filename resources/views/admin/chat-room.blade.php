{{--
============================================================
CHAT ROOM ADMIN — Ruang chat per pengajuan gadai
============================================================
Fitur utama (sama seperti nasabah):
- Bubble chat kiri (nasabah) / kanan (admin)
- JavaScript polling 5 detik + auto-scroll + kirim tanpa reload
- Tombol kirim pengingat jatuh tempo otomatis
--}}
@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-8 max-w-5xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('admin.chat') }}" class="text-slate-400 hover:text-blue-600 transition font-bold flex items-center gap-1">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-black">Chat #{{ $gadai->kode_booking }}</span>
        </div>
        {{-- Info Nasabah --}}
        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-[10px]">
                {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 2) }}
            </div>
            <div>
                <p class="text-xs font-bold text-slate-900">{{ $gadai->pemilik->nama_lengkap ?? '-' }}</p>
                <p class="text-[10px] text-slate-400">{{ $gadai->pemilik->nomor_wa ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Container Chat --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-50 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-200px)] min-h-[500px]">

        {{-- Header Chat --}}
        <div class="p-5 md:p-6 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs">
                    {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 2) }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</h4>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $gadai->deskripsi_barang }}</p>
                </div>
            </div>

            {{-- Tombol Pengingat Otomatis --}}
            @if($gadai->status === 'aktif' && $gadai->tanggal_jatuh_tempo)
                <button onclick="kirimPengingat()"
                        class="hidden md:flex items-center gap-2 px-4 py-2 bg-amber-500 text-white rounded-xl text-xs font-bold hover:bg-amber-600 transition shadow-sm">
                    <span class="material-symbols-outlined text-sm">notifications_active</span>
                    Kirim Pengingat
                </button>
            @endif
        </div>

        {{-- Area Pesan --}}
        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-4 scroll-smooth" id="pesanContainer">
            @forelse($riwayatPesan as $pesan)
                @if($pesan->peran_pengirim === 'admin')
                    {{-- Pesan dari Admin (Kanan, biru tua) --}}
                    <div class="flex flex-col items-end">
                        <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">Admin (Saya)</span>
                        <div class="max-w-[80%] bg-slate-900 text-white p-4 rounded-2xl rounded-tr-none shadow-md">
                            @if($pesan->file_gambar)
                                <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">
                            @endif
                            @if($pesan->isi_pesan)
                                <p class="text-sm leading-relaxed">{{ $pesan->isi_pesan }}</p>
                            @endif
                            <p class="text-[8px] mt-2 opacity-50 text-right">{{ $pesan->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @else
                    {{-- Pesan dari Nasabah (Kiri, putih) --}}
                    <div class="flex flex-col items-start">
                        <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</span>
                        <div class="max-w-[80%] bg-slate-100 text-slate-800 p-4 rounded-2xl rounded-tl-none border border-slate-200">
                            @if($pesan->file_gambar)
                                <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">
                            @endif
                            @if($pesan->isi_pesan)
                                <p class="text-sm leading-relaxed font-medium">{{ $pesan->isi_pesan }}</p>
                            @endif
                            <p class="text-[8px] mt-2 text-slate-400">{{ $pesan->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-20 text-slate-300 italic text-sm" id="emptyState">
                    Belum ada percakapan. Kirim taksiran harga pertama.
                </div>
            @endforelse

            {{-- Indikator Mengetik --}}
            <div id="typingIndicator" class="hidden">
                <div class="flex flex-col items-start">
                    <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }} sedang mengetik</span>
                    <div class="bg-slate-100 p-3 rounded-2xl rounded-tl-none border border-slate-200 typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preview Gambar --}}
        <div id="imagePreviewContainer" class="hidden px-6 py-3 border-t border-slate-50 bg-slate-50/50 flex items-center gap-4">
            <div class="relative w-20 h-20 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img id="imagePreview" src="" class="w-full h-full object-cover">
                <button type="button" onclick="cancelImage()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-0.5 shadow-md">
                    <span class="material-symbols-outlined text-[14px]">close</span>
                </button>
            </div>
            <p class="text-xs text-slate-500 italic">Gambar siap dikirim...</p>
        </div>

        {{-- Input Area --}}
        <div class="p-4 md:p-6 border-t border-slate-50 flex-shrink-0">
            <form id="formKirimPesan" class="flex items-center gap-3" enctype="multipart/form-data">
                @csrf
                <button type="button" onclick="document.getElementById('inputGambar').click()" 
                        class="p-4 text-slate-400 hover:text-blue-600 transition-colors active:scale-95">
                    <span class="material-symbols-outlined text-2xl">image</span>
                </button>
                <input type="file" id="inputGambar" accept="image/*" class="hidden">

                <input type="text" name="pesan" id="inputPesan" autocomplete="off"
                       placeholder="Ketik taksiran harga atau balasan..."
                       class="flex-1 bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                
                <button type="submit" id="btnKirim"
                        class="p-4 bg-slate-900 text-white rounded-2xl hover:bg-blue-600 transition shadow-lg shadow-slate-200 active:scale-95">
                    <span class="material-symbols-outlined text-xl">send</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Animasi Titik-Titik Mengetik */
    .typing-dots span {
        width: 6px;
        height: 6px;
        margin: 0 2px;
        background-color: #94a3b8;
        border-radius: 50%;
        display: inline-block;
        animation: typing 1s infinite ease-in-out;
    }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
</style>

<script>
    // Variabel global
    const idPengajuan = {{ $gadai->id }};
    const urlAmbilPesan = '{{ route("admin.chat.pesan", $gadai->id) }}';
    const urlKirimPesan = '{{ route("admin.pesan", $gadai->id) }}';
    const urlUpdateTyping = '{{ route("admin.chat.typing", $gadai->id) }}';
    const csrfToken = '{{ csrf_token() }}';
    let jumlahPesanTerakhir = {{ $riwayatPesan->count() }};
    let fileKompres = null;
    let typingTimer = null;

    function scrollKeBawah() {
        const container = document.getElementById('pesanContainer');
        container.scrollTop = container.scrollHeight;
    }

    /**
     * Kompres Gambar ke WebP di Client-side
     */
    function kompresGambar(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = (event) => {
                const img = new Image();
                img.src = event.target.result;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;
                    const max = 1200;
                    if (width > max || height > max) {
                        if (width > height) {
                            height *= max / width;
                            width = max;
                        } else {
                            width *= max / height;
                            height = max;
                        }
                    }
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob((blob) => {
                        resolve(new File([blob], file.name.split('.')[0] + '.webp', { type: 'image/webp' }));
                    }, 'image/webp', 0.7);
                };
            };
        });
    }

    document.getElementById('inputGambar').addEventListener('change', async function() {
        if (this.files[0]) {
            fileKompres = await kompresGambar(this.files[0]);
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreviewContainer').classList.remove('hidden');
            };
            reader.readAsDataURL(fileKompres);
        }
    });

    function cancelImage() {
        fileKompres = null;
        document.getElementById('inputGambar').value = '';
        document.getElementById('imagePreviewContainer').classList.add('hidden');
    }

    document.getElementById('inputPesan').addEventListener('input', function() {
        if (!typingTimer) {
            fetch(urlUpdateTyping, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
        }
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => { typingTimer = null; }, 3000);
    });

    function renderPesan(data) {
        const container = document.getElementById('pesanContainer');
        const empty = document.getElementById('emptyState');
        if (empty) empty.remove();

        let html = '';
        data.pesan.forEach(function(p) {
            if (p.milik_saya) {
                html += '<div class="flex flex-col items-end">';
                html += '  <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">' + p.nama_pengirim + ' (Saya)</span>';
                html += '  <div class="max-w-[80%] bg-slate-900 text-white p-4 rounded-2xl rounded-tr-none shadow-md">';
                if(p.file_gambar) html += '    <img src="'+p.file_gambar+'" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">';
                if(p.isi_pesan) html += '    <p class="text-sm leading-relaxed">' + p.isi_pesan + '</p>';
                html += '    <p class="text-[8px] mt-2 opacity-50 text-right">' + p.waktu + '</p>';
                html += '  </div>';
                html += '</div>';
            } else {
                html += '<div class="flex flex-col items-start">';
                html += '  <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">' + p.nama_pengirim + '</span>';
                html += '  <div class="max-w-[80%] bg-slate-100 text-slate-800 p-4 rounded-2xl rounded-tl-none border border-slate-200">';
                if(p.file_gambar) html += '    <img src="'+p.file_gambar+'" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">';
                if(p.isi_pesan) html += '    <p class="text-sm leading-relaxed font-medium">' + p.isi_pesan + '</p>';
                html += '    <p class="text-[8px] mt-2 text-slate-400">' + p.waktu + '</p>';
                html += '  </div>';
                html += '</div>';
            }
        });

        container.innerHTML = html;
        container.appendChild(document.getElementById('typingIndicator'));
        
        if (data.is_typing) {
            document.getElementById('typingIndicator').classList.remove('hidden');
        } else {
            document.getElementById('typingIndicator').classList.add('hidden');
        }
        
        scrollKeBawah();
    }

    function pollingPesan() {
        fetch(urlAmbilPesan)
            .then(r => r.json())
            .then(data => {
                if (data.pesan.length !== jumlahPesanTerakhir || data.is_typing) {
                    jumlahPesanTerakhir = data.pesan.length;
                    renderPesan(data);
                }
            })
            .catch(err => console.log('Polling error:', err));
    }

    document.getElementById('formKirimPesan').addEventListener('submit', function(e) {
        e.preventDefault();
        const input = document.getElementById('inputPesan');
        const pesan = input.value.trim();
        if (!pesan && !fileKompres) return;

        const btn = document.getElementById('btnKirim');
        btn.disabled = true;

        const formData = new FormData();
        formData.append('pesan', pesan);
        if (fileKompres) formData.append('gambar', fileKompres);

        fetch(urlKirimPesan, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(() => {
            input.value = '';
            cancelImage();
            btn.disabled = false;
            pollingPesan();
        })
        .catch(err => {
            console.log('Kirim error:', err);
            btn.disabled = false;
        });
    });

    /**
     * KIRIM PENGINGAT OTOMATIS: Tetap berfungsi seperti sebelumnya
     */
    function kirimPengingat() {
        const nama = '{{ $gadai->pemilik->nama_lengkap ?? "Nasabah" }}';
        const barang = '{{ $gadai->deskripsi_barang }}';
        const jatuhTempo = '{{ $gadai->tanggal_jatuh_tempo ? $gadai->tanggal_jatuh_tempo->format("d/m/Y") : "-" }}';
        const totalTebus = '{{ $gadai->nominal_pinjaman ? "Rp " . number_format($gadai->nominal_pinjaman + ($gadai->nominal_pinjaman * ($gadai->persentase_bunga ?? 0) / 100), 0, ",", ".") : "-" }}';

        const pesan = 'Halo ' + nama + ', ' + barang + ' Anda jatuh tempo pada ' + jatuhTempo + '. Total tebus: ' + totalTebus + '. Silakan lakukan penebusan sebelum tanggal tersebut.';

        document.getElementById('inputPesan').value = pesan;
        document.getElementById('inputPesan').focus();
    }

    document.addEventListener('DOMContentLoaded', function() {
        scrollKeBawah();
        setInterval(pollingPesan, 4000);
    });
</script>
@endsection
