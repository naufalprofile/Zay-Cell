{{--
============================================================
CHAT ROOM — Ruang chat per pengajuan gadai (Nasabah)
============================================================
Fitur utama:
- Bubble chat kiri (admin) / kanan (nasabah)
- JavaScript polling setiap 5 detik via fetch() + setInterval
- Auto-scroll ke bawah saat pesan baru masuk
- Kirim pesan tanpa reload halaman (fetch POST)
- Pesan ditandai "dibaca" saat halaman ini dibuka (di controller)
--}}
@extends('layouts.nasabah')

@section('content')
<div class="p-4 md:p-8 max-w-5xl mx-auto space-y-6">

    {{-- Breadcrumb Navigasi --}}
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('user.chat') }}" class="text-slate-400 hover:text-blue-600 transition font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            Kembali
        </a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-black">Chat #{{ $gadai->kode_booking }}</span>
    </div>

    {{-- Container Chat --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-50 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-200px)] min-h-[500px]">

        {{-- Header Chat --}}
        <div class="p-5 md:p-6 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs">ZC</div>
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">Customer Service Zay Cell</h4>
                    <p class="text-[10px] text-green-500 font-bold uppercase tracking-widest">Sedang Online</p>
                </div>
            </div>
        </div>

        {{-- Area Pesan (di-render oleh JavaScript) --}}
        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-4 scroll-smooth" id="pesanContainer">
            {{-- Pesan awal di-render dari server (untuk SEO & first load) --}}
            @forelse($riwayatPesan as $pesan)
                @if($pesan->peran_pengirim === 'nasabah')
                    {{-- Pesan dari Nasabah (Kanan, biru) --}}
                    <div class="flex flex-col items-end">
                        <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">{{ Auth::user()->nama_lengkap }} (Saya)</span>
                        <div class="max-w-[80%] bg-blue-600 text-white p-4 rounded-2xl rounded-tr-none shadow-md">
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
                    {{-- Pesan dari Admin (Kiri, abu-abu) --}}
                    <div class="flex flex-col items-start">
                        <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">Admin Zay Cell</span>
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
                {{-- State kosong --}}
                <div class="text-center py-20 text-slate-300 italic text-sm" id="emptyState">
                    Belum ada percakapan. Kirim pesan pertama untuk bertanya.
                </div>
            @endforelse
            
            {{-- Indikator Mengetik --}}
            <div id="typingIndicator" class="hidden">
                <div class="flex flex-col items-start">
                    <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">Admin sedang mengetik</span>
                    <div class="bg-slate-100 p-3 rounded-2xl rounded-tl-none border border-slate-200 typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preview Gambar sebelum Kirim --}}
        <div id="imagePreviewContainer" class="hidden px-6 py-3 border-t border-slate-50 bg-slate-50/50 flex items-center gap-4">
            <div class="relative w-20 h-20 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img id="imagePreview" src="" class="w-full h-full object-cover">
                <button type="button" onclick="cancelImage()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-0.5 shadow-md">
                    <span class="material-symbols-outlined text-[14px]">close</span>
                </button>
            </div>
            <p class="text-xs text-slate-500 italic">Gambar siap dikirim...</p>
        </div>

        {{-- Input Area (Kirim Pesan tanpa reload) --}}
        <div class="p-4 md:p-6 border-t border-slate-50 flex-shrink-0">
            <form id="formKirimPesan" class="flex items-center gap-3" enctype="multipart/form-data">
                @csrf
                {{-- Tombol Lampiran Gambar --}}
                <button type="button" onclick="document.getElementById('inputGambar').click()" 
                        class="p-4 text-slate-400 hover:text-blue-600 transition-colors active:scale-95">
                    <span class="material-symbols-outlined text-2xl">image</span>
                </button>
                <input type="file" id="inputGambar" accept="image/*" class="hidden">

                <input type="text" name="pesan" id="inputPesan" autocomplete="off"
                       placeholder="Ketik pesan..."
                       class="flex-1 bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                
                <button type="submit" id="btnKirim"
                        class="p-4 bg-blue-600 text-white rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 active:scale-95">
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
    const urlAmbilPesan = '{{ route("user.chat.pesan", $gadai->id) }}';
    const urlKirimPesan = '{{ route("user.pesan", $gadai->id) }}';
    const urlUpdateTyping = '{{ route("user.chat.typing", $gadai->id) }}';
    const csrfToken = '{{ csrf_token() }}';
    let jumlahPesanTerakhir = {{ $riwayatPesan->count() }};
    let fileKompres = null;
    let typingTimer = null;

    /**
     * Scroll ke bawah
     */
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

    /**
     * Preview Gambar
     */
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

    /**
     * Update Status Mengetik
     */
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

    /**
     * Render Pesan
     */
    function renderPesan(data) {
        const container = document.getElementById('pesanContainer');
        const empty = document.getElementById('emptyState');
        if (empty) empty.remove();

        let html = '';
        data.pesan.forEach(function(p) {
            if (p.milik_saya) {
                html += '<div class="flex flex-col items-end">';
                html += '  <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">' + p.nama_pengirim + ' (Saya)</span>';
                html += '  <div class="max-w-[80%] bg-blue-600 text-white p-4 rounded-2xl rounded-tr-none shadow-md">';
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
        
        // Tambahkan indikator mengetik kembali (karena innerHTML mereset)
        container.appendChild(document.getElementById('typingIndicator'));
        
        // Tampilkan/Sembunyikan Indikator Mengetik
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

    /**
     * Kirim Pesan
     */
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

    document.addEventListener('DOMContentLoaded', function() {
        scrollKeBawah();
        setInterval(pollingPesan, 4000); // Poll setiap 4 detik
    });
</script>
@endsection
