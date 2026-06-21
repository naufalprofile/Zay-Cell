{{--
============================================================
PENGATURAN — Profil admin
============================================================
Admin dapat mengubah nama, nomor WA, dan password.
Validasi:
- Nama     : hanya huruf & spasi (tidak boleh angka/simbol)
- WA       : hanya angka (tidak boleh huruf/simbol)
- Password : bebas (huruf, angka, simbol) + toggle show/hide
Info Sistem dihapus sesuai permintaan.
--}}
@extends('layouts.admin')

@section('content')
    {{-- [KOMENTAR INDO] Container utama --}}
    <div class="p-4 md:p-6 space-y-6 max-w-4xl mx-auto">

        {{-- [KOMENTAR INDO] Header halaman pengaturan --}}
        <header>
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Pengaturan</h2>
            <p class="text-xs text-slate-500 font-medium">Kelola profil admin.</p>
        </header>

        {{-- [KOMENTAR INDO] Notifikasi sukses setelah berhasil menyimpan --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 p-3.5 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-base">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        {{-- [KOMENTAR INDO] Notifikasi error dari server (validasi backend) --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-600 p-3.5 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- [KOMENTAR INDO] Kolom Kiri: Avatar saja (Info Sistem dihapus sesuai request) --}}
            <div>
                <div class="bg-slate-900 rounded-xl p-5 text-center text-white shadow-md relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-blue-900"></div>
                    <div class="relative z-10">
                        {{-- [KOMENTAR INDO] Avatar inisial nama admin --}}
                        <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-xl font-black border-2 border-white/30">
                            {{ substr($pengguna->nama_lengkap, 0, 2) }}
                        </div>
                        <h3 class="text-base font-black">{{ $pengguna->nama_lengkap }}</h3>
                        <span class="text-[9px] font-bold text-blue-300 uppercase tracking-widest">Administrator</span>
                    </div>
                </div>
            </div>

            {{-- [KOMENTAR INDO] Kolom Kanan: Form edit profil admin --}}
            <div class="lg:col-span-2">
                {{--
                    [KOMENTAR INDO] Form pengaturan admin.
                    - Validasi CLIENT-SIDE  : via JS di bawah (real-time saat mengetik + saat submit)
                    - Validasi SERVER-SIDE  : di AdminController::updatePengaturan() via Laravel Validator
                    - Alpine.js x-data      : untuk state toggle show/hide password
                --}}
                <form
                    action="{{ route('admin.pengaturan.update') }}"
                    method="POST"
                    id="formPengaturan"
                    class="bg-white rounded-xl p-5 md:p-6 border border-slate-100 shadow-sm space-y-4"
                    x-data="{ lihatPassword: false }"
                >
                    @csrf

                    {{-- ===================== SEKSI: DATA ADMIN ===================== --}}
                    <div>
                        <h3 class="text-xs font-black text-slate-900 mb-4 flex items-center gap-2 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-blue-600 text-sm">person</span>
                            Data Admin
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
                                {{-- [KOMENTAR INDO] Pesan error nama — tersembunyi secara default, muncul jika ada karakter tidak valid --}}
                                <p id="errNama" class="text-[10px] text-red-500 font-bold hidden">
                                    Nama hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).
                                </p>
                            </div>

                            {{-- ---- INPUT: NOMOR WHATSAPP ----
                                 [KOMENTAR INDO] Wajib diisi.
                                 Hanya angka yang diizinkan. Huruf dan simbol apapun langsung ditolak. --}}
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
                                    placeholder="+6289xxxxx"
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
                            Kosongkan jika tidak ingin mengubah. Boleh huruf, angka, dan simbol.
                        </p>

                        {{-- ---- INPUT: PASSWORD dengan toggle show/hide ----
                             [KOMENTAR INDO] Password bebas: angka, huruf, simbol semua boleh.
                             Tombol mata di sisi kanan untuk tampilkan/sembunyikan. --}}
                        <div class="space-y-1.5 md:max-w-xs">
                            <label for="password_baru"
                                   class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                Password Baru (6 Digit)
                            </label>

                            {{-- [KOMENTAR INDO] Wrapper relative agar tombol mata bisa diletakkan di dalam input --}}
                            <div class="relative">
                                {{-- [KOMENTAR INDO] :type berpindah antara 'password' dan 'text' berdasarkan state lihatPassword --}}
                                <input
                                    :type="lihatPassword ? 'text' : 'password'"
                                    id="password_baru"
                                    name="password_baru"
                                    value="{{ old('password_baru', 'Zay@13') }}"
                                    placeholder="Masukkan 6 digit password baru"
                                    maxlength="6"
                                    autocomplete="new-password"
                                    oninput="validasiPassword(this)"
                                    class="w-full bg-slate-50 rounded-xl px-4 py-2.5 pr-10 text-xs font-semibold focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition border-2 border-transparent focus:border-blue-500"
                                >

                                {{-- [KOMENTAR INDO] Tombol toggle show/hide password —
                                     @click membalik nilai lihatPassword
                                     Ikon berubah: visibility (buka) atau visibility_off (tutup) --}}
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

                            {{-- [KOMENTAR INDO] Pesan error password — muncul jika tidak kosong tapi kurang dari 6 digit --}}
                            <p id="errPassword" class="text-[10px] text-red-500 font-bold hidden">
                                Password baru wajib berisi 6 karakter.
                            </p>
                        </div>
                    </div>

                    {{-- [KOMENTAR INDO] Tombol simpan perubahan --}}
                    <div class="flex justify-end pt-2">
                        <button
                            type="submit"
                            id="btnSimpan"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-md hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all"
                        >
                            Simpan Pengaturan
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
            const regex = /^[\p{L}\s]*$/u; // [KOMENTAR INDO] \p{L} = semua karakter huruf unicode
            const errEl = document.getElementById('errNama');

            if (!regex.test(input.value)) {
                // [KOMENTAR INDO] Hapus karakter tidak valid secara langsung (tidak perlu tekan submit dulu)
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
            const regex = /^[0-9]*$/; // [KOMENTAR INDO] hanya angka diizinkan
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
        document.getElementById('formPengaturan').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama_lengkap').value.trim();
            const wa   = document.getElementById('nomor_wa').value.trim();
            const pass = document.getElementById('password_baru').value;
            let valid  = true;

            // [KOMENTAR INDO] Validasi nama: wajib isi, hanya huruf dan spasi
            const regexNama = /^[\p{L}\s]+$/u;
            if (!regexNama.test(nama) || nama === '') {
                document.getElementById('errNama').classList.remove('hidden');
                valid = false;
            }

            // [KOMENTAR INDO] Validasi WA: wajib isi, hanya angka
            const regexWA = /^[0-9]+$/;
            if (!regexWA.test(wa) || wa === '') {
                document.getElementById('errWA').classList.remove('hidden');
                valid = false;
            }

            // [KOMENTAR INDO] Validasi password: jika diisi, wajib 6 karakter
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
    </script>
@endsection