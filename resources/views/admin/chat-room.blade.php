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
{{-- [KOMENTAR INDO] Jarak layout dirampingkan (reduce) agar hemat ruang di mobile dan lebih minimalis --}}
<div class="p-3 md:p-4 max-w-4xl mx-auto space-y-4">

    {{-- Breadcrumb --}}
    <div class="flex items-center justify-between text-xs">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.chat') }}" class="text-slate-400 hover:text-blue-600 transition font-bold flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Kembali
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-black">Chat #{{ $gadai->kode_booking }}</span>
        </div>
        {{-- Info Nasabah --}}
        <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-xl border border-slate-100 shadow-sm">
            <div class="w-6 h-6 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-[9px] uppercase">
                {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 2) }}
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-900 leading-tight">{{ $gadai->pemilik->nama_lengkap ?? '-' }}</p>
                <p class="text-[8px] text-slate-400 leading-none">{{ $gadai->pemilik->nomor_wa ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Container Chat: Tinggi diubah menjadi h-[calc(100vh-140px)] agar mentok ke atas dan lebih ringkas --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-140px)] min-h-[450px]">

        {{-- Header Chat --}}
        <div class="p-3 md:p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs uppercase">
                    {{ substr($gadai->pemilik->nama_lengkap ?? 'N', 0, 2) }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 text-xs">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</h4>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ $gadai->deskripsi_barang }}</p>
                </div>
            </div>

            {{-- Tombol Pengingat Otomatis --}}
            @if($gadai->status === 'aktif' && $gadai->tanggal_jatuh_tempo)
                <button onclick="kirimPengingat()"
                        class="hidden md:flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 text-white rounded-lg text-[10px] font-bold hover:bg-amber-600 transition shadow-sm">
                    <span class="material-symbols-outlined text-sm">notifications_active</span>
                    Kirim Pengingat
                </button>
            @endif
        </div>

        {{-- Area Pesan --}}
        <div class="flex-1 overflow-y-auto p-4 md:p-6 space-y-3.5 scroll-smooth" id="pesanContainer">
            @forelse($riwayatPesan as $pesan)
                @if($pesan->peran_pengirim === 'admin')
                    {{-- Pesan dari Admin (Kanan, biru tua) --}}
                    <div class="flex flex-col items-end group/msg relative">
                        <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">Admin (Saya)</span>
                        <div class="flex items-center gap-2 max-w-[85%]">
                            
                            {{-- [KOMENTAR INDO] Tombol titik tiga untuk aksi edit pesan yang dikirim --}}
                            <div class="relative opacity-0 group-hover/msg:opacity-100 transition-opacity dropdown-msg-container">
                                <button onclick="toggleMsgDropdown(event, {{ $pesan->id }})" 
                                        class="text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none">
                                    <span class="material-symbols-outlined text-[16px] block">more_vert</span>
                                </button>
                                <div id="dropdown-msg-{{ $pesan->id }}" class="hidden absolute right-0 mt-1 w-28 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-10">
                                    <button onclick="mulaiEditPesan({{ $pesan->id }}, '{{ addslashes($pesan->isi_pesan) }}')" 
                                            class="w-full text-left px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1 transition">
                                        <span class="material-symbols-outlined text-xs">edit</span> Edit
                                    </button>
                                    <button onclick="hapusPesan({{ $pesan->id }})" 
                                            class="w-full text-left px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1 transition">
                                        <span class="material-symbols-outlined text-xs">delete</span> Hapus
                                    </button>
                                </div>
                            </div>

                            {{-- Bubble Pesan --}}
                            <div id="msg-content-{{ $pesan->id }}" class="bg-slate-900 text-white py-2.5 px-4 rounded-2xl rounded-tr-none shadow-md">
                                @if($pesan->file_gambar)
                                    <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">
                                @endif
                                @if($pesan->isi_pesan)
                                    <p class="text-sm leading-relaxed msg-text">{{ $pesan->isi_pesan }}</p>
                                @endif
                                <p class="text-[8px] mt-2 opacity-50 text-right">{{ $pesan->created_at->format('H:i') }} · {{ $pesan->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Pesan dari Nasabah (Kiri, putih) --}}
                    <div class="flex flex-col items-start">
                        <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">{{ $gadai->pemilik->nama_lengkap ?? 'Nasabah' }}</span>
                        <div class="max-w-[85%] bg-slate-100 text-slate-800 py-2.5 px-4 rounded-2xl rounded-tl-none border border-slate-200">
                            @if($pesan->file_gambar)
                                <img src="{{ asset('storage/' . $pesan->file_gambar) }}" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">
                            @endif
                            @if($pesan->isi_pesan)
                                <p class="text-sm leading-relaxed font-medium">{{ $pesan->isi_pesan }}</p>
                            @endif
                            <p class="text-[8px] mt-2 text-slate-400">{{ $pesan->created_at->format('H:i') }} · {{ $pesan->created_at->translatedFormat('d M Y') }}</p>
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
                    <div class="bg-slate-100 py-2 px-3.5 rounded-2xl rounded-tl-none border border-slate-200 typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Preview Gambar --}}
        <div id="imagePreviewContainer" class="hidden px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center gap-4">
            <div class="relative w-16 h-16 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img id="imagePreview" src="" class="w-full h-full object-cover">
                <button type="button" onclick="cancelImage()" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-0.5 shadow-md">
                    <span class="material-symbols-outlined text-[12px] block">close</span>
                </button>
            </div>
            <p class="text-[10px] text-slate-500 italic">Gambar siap dikirim (dalam KB)...</p>
        </div>

        {{-- Input Area --}}
        <div class="p-3 md:p-4 border-t border-slate-100 flex-shrink-0">
            {{-- [KOMENTAR INDO] Banner Mode Edit yang muncul ketika user sedang mengedit pesan --}}
            <div id="editModeBanner" class="hidden flex items-center justify-between bg-blue-50 px-4 py-2 border border-blue-100 rounded-2xl text-xs font-bold text-blue-700 mb-2 transition-all">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">edit</span> Mengedit pesan...
                </span>
                <button type="button" onclick="batalEditMode()" class="text-blue-500 hover:text-blue-700 focus:outline-none">
                    <span class="material-symbols-outlined text-sm block">close</span>
                </button>
            </div>

            <form id="formKirimPesan" class="flex items-center gap-2" enctype="multipart/form-data">
                @csrf
                <button type="button" id="btnLampiran" onclick="document.getElementById('inputGambar').click()" 
                        class="p-3 text-slate-400 hover:text-blue-600 transition-colors active:scale-95 flex-shrink-0">
                    <span class="material-symbols-outlined text-xl block">image</span>
                </button>
                <input type="file" id="inputGambar" accept="image/*" class="hidden">

                <input type="text" name="pesan" id="inputPesan" autocomplete="off"
                       placeholder="Ketik taksiran harga atau balasan..."
                       class="flex-1 bg-slate-50 border-none rounded-2xl px-5 py-3 text-xs focus:ring-2 focus:ring-blue-500 outline-none transition">
                
                <button type="submit" id="btnKirim"
                        class="p-3 bg-slate-900 text-white rounded-2xl hover:bg-blue-600 transition shadow-lg shadow-slate-100 active:scale-95 flex-shrink-0">
                    <span class="material-symbols-outlined text-lg block">send</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    /* [KOMENTAR INDO] Animasi Titik-Titik Mengetik WhatsApp/Telegram Style (Wavy Scale & Pulse) */
    .typing-dots span {
        width: 6px;
        height: 6px;
        margin: 0 1.5px;
        background-color: #3b82f6;
        border-radius: 50%;
        display: inline-block;
        animation: typing 1.4s infinite ease-in-out both;
    }
    .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
    .typing-dots span:nth-child(2) { animation-delay: -0.16s; }
    @keyframes typing {
        0%, 80%, 100% { transform: scale(0.3); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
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

    // [KOMENTAR INDO] State untuk Fitur Edit Pesan
    let isEditing = false;
    let editingMessageId = null;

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
                    const max = 1000; // Ukuran disesuaikan agar hemat KB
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
                    }, 'image/webp', 0.6); // Kualitas diturunkan sedikit agar file lebih kecil (KB)
                };
            };
        });
    }

    // Listener input file gambar
    document.getElementById('inputGambar').addEventListener('change', async function() {
        if (this.files[0]) {
            const file = this.files[0];
            // Batas maksimal file asli sebelum kompresi
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB.');
                this.value = '';
                return;
            }
            
            // Proses kompresi gambar
            fileKompres = await kompresGambar(file);
            
            // [KOMENTAR INDO] Validasi file hasil kompresi dipastikan dalam KB (di bawah 900KB)
            if (fileKompres.size > 900 * 1024) {
                alert('Hasil kompresi gambar melebihi 900 KB. Silakan gunakan gambar lain yang lebih kecil.');
                cancelImage();
                return;
            }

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

    // Listener ketik pesan untuk trigger typing indicator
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
     * [KOMENTAR INDO] Mengontrol visibilitas menu dropdown edit pesan
     */
    function toggleMsgDropdown(event, id) {
        event.stopPropagation();
        event.preventDefault();
        
        // Tutup semua dropdown yang lain terlebih dahulu
        document.querySelectorAll('.dropdown-msg-container div').forEach(el => {
            if (el.id !== 'dropdown-msg-' + id) {
                el.classList.add('hidden');
            }
        });

        const dropdown = document.getElementById('dropdown-msg-' + id);
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    }

    /**
     * [KOMENTAR INDO] Memulai mode Edit Pesan
     */
    function mulaiEditPesan(id, text) {
        isEditing = true;
        editingMessageId = id;

        // Isi form input dengan teks pesan lama
        const input = document.getElementById('inputPesan');
        input.value = text;
        input.focus();

        // Tampilkan banner Edit Mode
        document.getElementById('editModeBanner').classList.remove('hidden');
        
        // Sembunyikan tombol lampiran gambar karena edit pesan hanya untuk teks
        document.getElementById('btnLampiran').classList.add('hidden');
        cancelImage();

        // Tutup dropdown menu
        const dropdown = document.getElementById('dropdown-msg-' + id);
        if (dropdown) {
            dropdown.classList.add('hidden');
        }
    }

    /**
     * [KOMENTAR INDO] Membatalkan mode Edit Pesan
     */
    function batalEditMode() {
        isEditing = false;
        editingMessageId = null;

        // Kosongkan input pesan
        document.getElementById('inputPesan').value = '';
        
        // Sembunyikan banner & tampilkan kembali tombol lampiran
        document.getElementById('editModeBanner').classList.add('hidden');
        document.getElementById('btnLampiran').classList.remove('hidden');
    }

    // [KOMENTAR INDO] Klik di luar dropdown untuk menutupnya secara otomatis
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-msg-container div').forEach(el => {
            el.classList.add('hidden');
        });
    });

    /**
     * [KOMENTAR INDO] Hapus satu pesan dari bubble chat (hanya pesan milik admin)
     * Kirim request DELETE ke endpoint hapusPesan lalu refresh polling
     */
    function hapusPesan(id) {
        // Tutup dropdown terlebih dahulu
        const dropdown = document.getElementById('dropdown-msg-' + id);
        if (dropdown) dropdown.classList.add('hidden');

        // Kirim request DELETE ke server
        fetch('/admin/chat/message/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                // Hapus bubble pesan dari DOM langsung tanpa menunggu polling
                const msgEl = document.getElementById('msg-content-' + id);
                if (msgEl) msgEl.closest('.flex.flex-col').remove();
                // Kurangi hitungan pesan agar polling mendeteksi perubahan
                jumlahPesanTerakhir = Math.max(0, jumlahPesanTerakhir - 1);
            } else {
                console.warn('Gagal hapus pesan:', res.error);
            }
        })
        .catch(err => console.log('Hapus pesan error:', err));
    }

    /**
     * Render percakapan dari data polling API terbaru
     */
    function renderPesan(data) {
        const container = document.getElementById('pesanContainer');
        const empty = document.getElementById('emptyState');
        if (empty) empty.remove();

        let html = '';
        data.pesan.forEach(function(p) {
            if (p.milik_saya) {
                html += '<div class="flex flex-col items-end group/msg relative">';
                html += '  <span class="text-[9px] font-bold text-slate-400 mb-1 mr-1 uppercase">' + p.nama_pengirim + ' (Saya)</span>';
                html += '  <div class="flex items-center gap-2 max-w-[85%]">';
                
                // Escape karakter petik agar aman dalam JavaScript inline button
                const escapedPesan = p.isi_pesan.replace(/'/g, "\\'").replace(/"/g, '&quot;');
                
                // Dropdown menu edit pesan (Tampil jika kursor diarahkan ke bubble pesan)
                html += '    <div class="relative opacity-0 group-hover\/msg:opacity-100 transition-opacity dropdown-msg-container">';
                html += '      <button onclick="toggleMsgDropdown(event, ' + p.id + ')" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none">';
                html += '        <span class="material-symbols-outlined text-[16px] block">more_vert</span>';
                html += '      </button>';
                html += '      <div id="dropdown-msg-' + p.id + '" class="hidden absolute right-0 mt-1 w-28 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-10">';
                html += '        <button onclick="mulaiEditPesan(' + p.id + ', \'' + escapedPesan + '\')" class="w-full text-left px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1 transition">';
                html += '          <span class="material-symbols-outlined text-xs">edit</span> Edit';
                html += '        </button>';
                html += '        <button onclick="hapusPesan(' + p.id + ')" class="w-full text-left px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-1 transition">';
                html += '          <span class="material-symbols-outlined text-xs">delete</span> Hapus';
                html += '        </button>';
                html += '      </div>';
                html += '    </div>';

                // Bubble Chat
                html += '    <div id="msg-content-' + p.id + '" class="bg-slate-900 text-white py-2.5 px-4 rounded-2xl rounded-tr-none shadow-md">';
                if(p.file_gambar) {
                    html += '    <img src="'+p.file_gambar+'" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">';
                }
                if(p.isi_pesan) {
                    html += '    <p class="text-sm leading-relaxed msg-text">' + p.isi_pesan + '</p>';
                }
                html += '      <p class="text-[8px] mt-2 opacity-50 text-right">' + p.waktu + '</p>';
                html += '    </div>';

                html += '  </div>';
                html += '</div>';
            } else {
                // Pesan dari Nasabah (Kiri, putih)
                html += '<div class="flex flex-col items-start">';
                html += '  <span class="text-[9px] font-bold text-blue-600 mb-1 ml-1 uppercase">' + p.nama_pengirim + '</span>';
                html += '  <div class="max-w-[85%] bg-slate-100 text-slate-800 py-2.5 px-4 rounded-2xl rounded-tl-none border border-slate-200">';
                if(p.file_gambar) {
                    html += '    <img src="'+p.file_gambar+'" class="rounded-xl mb-2 max-w-[200px] h-auto cursor-zoom-in shadow-sm hover:opacity-90 transition" onclick="window.open(this.src)">';
                }
                if(p.isi_pesan) {
                    html += '    <p class="text-sm leading-relaxed font-medium">' + p.isi_pesan + '</p>';
                }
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

    // Submit form kirim / edit pesan
    document.getElementById('formKirimPesan').addEventListener('submit', function(e) {
        e.preventDefault();
        const input = document.getElementById('inputPesan');
        const pesan = input.value.trim();
        if (!pesan && !fileKompres) return;

        const btn = document.getElementById('btnKirim');
        btn.disabled = true;

        if (isEditing) {
            // [KOMENTAR INDO] Jika sedang dalam mode Edit, kirim request PATCH ke endpoint edit
            fetch('/admin/chat/message/' + editingMessageId + '/edit', {
                method: 'PATCH',
                headers: { 
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ pesan: pesan })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res.success) {
                    batalEditMode();
                    pollingPesan();
                } else {
                    alert(res.error || 'Gagal mengubah pesan.');
                }
            })
            .catch(err => {
                console.log('Edit error:', err);
                btn.disabled = false;
            });
        } else {
            // Kirim pesan baru (POST)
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
        }
    });

    /**
     * KIRIM PENGINGAT OTOMATIS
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
