{{--
============================================================
PROFIL & KEAMANAN — Halaman edit profil nasabah
============================================================
Nasabah dapat mengubah:
- Nama lengkap  : wajib huruf & spasi saja (tidak boleh angka/simbol)
- Nomor WhatsApp: wajib angka saja (tidak boleh huruf/simbol aneh)
- Password      : bebas karakter, toggle show/hide, panjang 6 karakter
Toast notifikasi muncul di kanan atas setelah simpan.
--}}
@extends('layouts.nasabah')

@section('content')

    {{-- ============================================================
         [KOMENTAR INDO] TOAST NOTIFIKASI — muncul di pojok kanan atas
         Sukses: hijau | Gagal (error server): merah
         Sembunyikan diri sendiri otomatis setelah 3 detik via JS di bawah.
    ============================================================ --}}

    {{-- [KOMENTAR INDO] Toast Sukses — hanya muncul jika session 'success' ada --}}
    @if(session('success'))
        <div
            id="toastSukses"
            class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white text-xs font-bold px-5 py-3 rounded-2xl shadow-xl"
            role="alert"
        >
            <span class="material-symbols-outlined text-base">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- [KOMENTAR INDO] Toast Gagal — hanya muncul jika ada error dari server --}}
    @if($errors->any())
        <div
            id="toastGagal"
            class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-red-600 text-white text-xs font-bold px-5 py-3 rounded-2xl shadow-xl"
            role="alert"
        >
            <span class="material-symbols-outlined text-base">error</span>
            Gagal disimpan. Periksa kembali isian Anda.
        </div>
    @endif

    {{-- [KOMENTAR INDO] Container utama — dirampingkan padding & gap --}}
    <div class="p-4 md:p-6 space-y-5 max-w-4xl mx-auto">

        {{-- [KOMENTAR INDO] Header halaman profil --}}
        <header>
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Profil & Keamanan</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola informasi akun dan keamanan login Anda.</p>
        </header>

        {{-- [KOMENTAR INDO] Grid: Kolom Kiri (avatar + info) | Kolom Kanan (form) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- ===================== KOLOM KIRI: Avatar + Info Akun ===================== --}}
            <div class="space-y-4">

                {{-- [KOMENTAR INDO] Kartu Avatar — inisial nama nasabah --}}
                <div class="bg-blue-600 rounded-xl p-6 text-center text-white shadow-md relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl font-black border-4 border-white/30">
                            {{ substr($pengguna->nama_lengkap, 0, 2) }}
                        </div>
                        <h3 class="text-sm font-black">{{ $pengguna->nama_lengkap }}</h3>
                        <span class="text-[9px] font-bold text-blue-200 uppercase tracking-widest">Nasabah Terverifikasi</span>
                    </div>
                </div>

                {{-- [KOMENTAR INDO] Info akun singkat (read-only) --}}
                <div class="bg-white rounded-xl p-5 border border-slate-50 shadow-sm space-y-3">
                    <h4 class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Informasi Akun</h4>
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Peran</span>
                            <span class="text-xs font-bold text-blue-600 uppercase">{{ $pengguna->peran }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Bergabung</span>
                            <span class="text-xs font-bold text-slate-900">{{ $pengguna->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Nomor WA</span>
                            <span class="text-xs font-bold text-slate-900">{{ $pengguna->nomor_wa }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== KOLOM KANAN: Form Edit Profil ===================== --}}
            <div class="lg:col-span-2">
                {{--
                    [KOMENTAR INDO] Form pengaturan profil nasabah.
                    - Validasi CLIENT-SIDE : via JS di bawah (real-time saat mengetik + saat submit)
                    - Validasi SERVER-SIDE : di NasabahController::updateProfil()
                    - Alpine.js x-data    : untuk state toggle show/hide password
                --}}
                <form
                    action="{{ route('user.profil.update') }}"
                    method="POST"
                    id="formProfil"
                    class="bg-white rounded-xl p-5 md:p-6 border border-slate-100 shadow-sm space-y-5"
                    x-data="{ lihatPassword: false }"
                >
                    @csrf

                    {{-- ===================== SEKSI: DATA PRIBADI ===================== --}}
                    <div>
                        <h3 class="text-xs font-black text-slate-900 mb-4 flex items-center gap-2 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-blue-600 text-sm">person</span>
                            Data Pribadi
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- ---- INPUT: NAMA LENGKAP ----
                                 [KOMENTAR INDO] Wajib diisi.
                                 Hanya huruf (termasuk huruf Indonesia) dan spasi yang diizinkan.
                                 Angka dan simbol apapun langsung ditolak saat mengetik. --}}
                            <div class="space-y-1.5">
                                <label for="nama_lengkap"
                                       class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                    Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                                    required
                                    placeholder="Masukkan nama lengkap"
                                    oninput="validasiNama(this)"
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500"
                                >
                                {{-- [KOMENTAR INDO] Pesan error nama — muncul jika ada karakter tidak valid --}}
                                <p id="errNama" class="text-[10px] text-red-500 font-bold hidden">
                                    Nama hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).
                                </p>
                            </div>

                            {{-- ---- INPUT: NOMOR WHATSAPP ----
                                 [KOMENTAR INDO] Wajib diisi.
                                 Hanya angka yang diizinkan. Huruf dan simbol apapun langsung ditolak.
                                 Placeholder: +62896xxxxx --}}
                            <div class="space-y-1.5">
                                <label for="nomor_wa"
                                       class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                    Nomor WhatsApp
                                </label>
                                <input
                                    type="tel"
                                    id="nomor_wa"
                                    name="nomor_wa"
                                    value="{{ old('nomor_wa', $pengguna->nomor_wa) }}"
                                    required
                                    placeholder="+62896xxxxx"
                                    oninput="validasiWA(this)"
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500"
                                >
                                {{-- [KOMENTAR INDO] Pesan error WA — muncul jika ada karakter bukan angka --}}
                                <p id="errWA" class="text-[10px] text-red-500 font-bold hidden">
                                    Nomor WhatsApp hanya boleh berisi angka (tidak boleh huruf atau simbol).
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== SEKSI: GANTI PASSWORD ===================== --}}
                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-xs font-black text-slate-900 mb-1 flex items-center gap-2 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-blue-600 text-sm">lock</span>
                            Ganti Password
                        </h3>
                        <p class="text-[10px] text-slate-400 font-medium mb-3">
                            Kosongkan jika tidak ingin mengubah. Boleh huruf, angka, dan simbol. Wajib 6 karakter.
                        </p>

                        {{-- ---- INPUT: PASSWORD dengan toggle show/hide ----
                             [KOMENTAR INDO] Password bebas: angka, huruf, simbol semua boleh.
                             Tombol mata di sisi kanan untuk tampilkan/sembunyikan teks password. --}}
                        <div class="space-y-1.5 md:max-w-xs">
                            <label for="password_baru"
                                   class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                Password Baru (6 Karakter)
                            </label>

                            {{-- [KOMENTAR INDO] Wrapper relative agar tombol mata bisa diletakkan di dalam input --}}
                            <div class="relative">
                                {{-- [KOMENTAR INDO] Input password diisi dengan plainPassword asli dari controller agar tidak kosong. --}}
                                <input
                                    :type="lihatPassword ? 'text' : 'password'"
                                    id="password_baru"
                                    name="password_baru"
                                    value="{{ $plainPassword }}"
                                    placeholder="Masukkan 6 karakter password baru"
                                    maxlength="6"
                                    autocomplete="new-password"
                                    oninput="validasiPassword(this)"
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 pr-10 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500"
                                >

                                {{-- [KOMENTAR INDO] Tombol toggle show/hide password.
                                     @click membalik nilai lihatPassword.
                                     Ikon berubah: visibility (tampil) atau visibility_off (sembunyikan). --}}
                                <button
                                    type="button"
                                    @click="lihatPassword = !lihatPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition focus:outline-none"
                                    :title="lihatPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                >
                                    <span
                                        class="material-symbols-outlined text-[18px] block"
                                        x-text="lihatPassword ? 'visibility_off' : 'visibility'"
                                    ></span>
                                </button>
                            </div>

                            {{-- [KOMENTAR INDO] Pesan error password — muncul jika diisi tapi bukan 6 karakter --}}
                            <p id="errPassword" class="text-[10px] text-red-500 font-bold hidden">
                                Password baru wajib berisi tepat 6 karakter.
                            </p>
                        </div>
                    </div>

                    {{-- [KOMENTAR INDO] Tombol simpan perubahan --}}
                    <div class="flex justify-end pt-1">
                        <button
                            type="submit"
                            id="btnSimpan"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-md hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== VALIDASI CLIENT-SIDE (JavaScript) ===================== --}}
    <script>
        /**
         * [KOMENTAR INDO] Validasi Nama Lengkap secara real-time saat mengetik.
         * Aturan: hanya huruf (termasuk huruf Indonesia seperti è, ñ, dll.) dan spasi.
         * Angka dan simbol apapun akan langsung dihapus dari input.
         */
        function validasiNama(input) {
            // [KOMENTAR INDO] \p{L} = semua karakter huruf unicode (mendukung huruf Indonesia)
            const regex = /^[\p{L}\s]*$/u;
            const errEl = document.getElementById('errNama');

            if (!regex.test(input.value)) {
                // [KOMENTAR INDO] Hapus karakter tidak valid secara langsung
                input.value = input.value.replace(/[^\p{L}\s]/gu, '');
                errEl.classList.remove('hidden');
                input.classList.add('border-red-400');
                input.classList.remove('border-transparent');
            } else {
                errEl.classList.add('hidden');
                input.classList.remove('border-red-400');
                input.classList.add('border-transparent');
            }
        }

        /**
         * [KOMENTAR INDO] Validasi Nomor WhatsApp secara real-time saat mengetik.
         * Aturan: hanya angka 0-9. Huruf dan simbol apapun akan langsung dihapus.
         */
        function validasiWA(input) {
            // [KOMENTAR INDO] Hanya angka 0-9 yang diizinkan
            const regex = /^[0-9]*$/;
            const errEl = document.getElementById('errWA');

            if (!regex.test(input.value)) {
                // [KOMENTAR INDO] Hapus karakter yang bukan angka
                input.value = input.value.replace(/[^0-9]/g, '');
                errEl.classList.remove('hidden');
                input.classList.add('border-red-400');
                input.classList.remove('border-transparent');
            } else {
                errEl.classList.add('hidden');
                input.classList.remove('border-red-400');
                input.classList.add('border-transparent');
            }
        }

        /**
         * [KOMENTAR INDO] Validasi Password secara real-time saat mengetik.
         * Aturan: jika diisi, wajib tepat 6 karakter. Boleh huruf, angka, simbol apapun.
         */
        function validasiPassword(input) {
            const errEl = document.getElementById('errPassword');

            if (input.value.length > 0 && input.value.length !== 6) {
                // [KOMENTAR INDO] Tampilkan error jika password tidak tepat 6 karakter
                errEl.classList.remove('hidden');
                input.classList.add('border-red-400');
                input.classList.remove('border-transparent');
            } else {
                errEl.classList.add('hidden');
                input.classList.remove('border-red-400');
                input.classList.add('border-transparent');
            }
        }

        /**
         * [KOMENTAR INDO] Validasi akhir sebelum form dikirim ke server.
         * Jika ada field yang tidak valid, submit dibatalkan dan pesan error ditampilkan.
         */
        document.getElementById('formProfil').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama_lengkap').value.trim();
            const wa   = document.getElementById('nomor_wa').value.trim();
            const pass = document.getElementById('password_baru').value;
            let valid  = true;

            // [KOMENTAR INDO] Cek nama: wajib diisi, hanya huruf dan spasi
            const regexNama = /^[\p{L}\s]+$/u;
            if (!regexNama.test(nama) || nama === '') {
                document.getElementById('errNama').classList.remove('hidden');
                valid = false;
            }

            // [KOMENTAR INDO] Cek WA: wajib diisi, hanya angka
            const regexWA = /^[0-9]+$/;
            if (!regexWA.test(wa) || wa === '') {
                document.getElementById('errWA').classList.remove('hidden');
                valid = false;
            }

            // [KOMENTAR INDO] Cek password: jika diisi, wajib tepat 6 karakter
            const errPass = document.getElementById('errPassword');
            if (pass.length > 0 && pass.length !== 6) {
                errPass.classList.remove('hidden');
                valid = false;
            } else {
                errPass.classList.add('hidden');
            }

            // [KOMENTAR INDO] Batalkan submit jika ada validasi yang gagal
            if (!valid) e.preventDefault();
        });

        /**
         * [KOMENTAR INDO] Auto-sembunyikan toast notifikasi setelah 3 detik.
         * Berlaku untuk toast sukses maupun toast gagal.
         */
        document.addEventListener('DOMContentLoaded', function () {
            // [KOMENTAR INDO] Daftar ID toast yang akan di-auto-hide
            ['toastSukses', 'toastGagal'].forEach(function(id) {
                const el = document.getElementById(id);
                if (el) {
                    // [KOMENTAR INDO] Setelah 3 detik, tambah class opacity-0 lalu hapus dari DOM
                    setTimeout(function () {
                        el.style.transition = 'opacity 0.5s ease';
                        el.style.opacity    = '0';
                        setTimeout(function () { el.remove(); }, 500);
                    }, 3000);
                }
            });
        });
    </script>
@endsection