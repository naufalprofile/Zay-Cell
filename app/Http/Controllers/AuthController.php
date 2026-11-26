<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\LayananWhatsApp;
use App\Support\NomorWa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Controller Autentikasi Reusable (Portal Nasabah & Portal Admin).
 * Menangani Login, Daftar Akun, Lupa Password, Reset Password, dan Logout.
 */
class AuthController extends Controller
{
    /**
     * Mengembalikan konfigurasi rute & tampilan berdasarkan portal ('admin' atau 'nasabah').
     */
    private function portalConfig(Request $request): array
    {
        $isAdmin = $request->is('admin/*');

        if ($isAdmin) {
            return [
                'isAdmin'          => true,
                'role'             => 'admin',
                'loginRoute'       => 'admin.auth.login',
                'loginPostRoute'   => 'admin.auth.login.post',
                'registerRoute'    => 'admin.auth.register',
                'registerPostRoute'=> 'admin.auth.register.post',
                'forgotRoute'      => 'admin.auth.forgot',
                'forgotPostRoute'  => 'admin.auth.forgot.post',
                'resetRoute'       => 'admin.auth.reset',
                'resetPostRoute'   => 'admin.auth.reset.post',
                'loginTitle'       => 'Portal Admin',
                'loginSubtitle'    => 'Silakan masuk dengan akun Admin untuk mengelola sistem Zay Cell.',
                'registerTitle'    => 'Daftar Akun Admin',
                'registerSubtitle' => 'Buat akun admin baru untuk mengelola operasional Zay Cell.',
            ];
        }

        return [
            'isAdmin'          => false,
            'role'             => 'nasabah',
            'loginRoute'       => 'admin.login',
            'loginPostRoute'   => 'admin.login.post',
            'registerRoute'    => 'auth.register',
            'registerPostRoute'=> 'auth.register.post',
            'forgotRoute'      => 'auth.forgot',
            'forgotPostRoute'  => 'auth.forgot.post',
            'resetRoute'       => 'auth.reset',
            'resetPostRoute'   => 'auth.reset.post',
            'loginTitle'       => 'Selamat Datang',
            'loginSubtitle'    => 'Silakan masuk untuk melanjutkan akses ke sistem Zay Cell.',
            'registerTitle'    => 'Daftar Akun Nasabah',
            'registerSubtitle' => 'Buat akun nasabah Zay Cell untuk mengajukan dan memantau gadai.',
        ];
    }

    /**
     * Menampilkan halaman login (Nasabah / Admin).
     */
    public function showLogin(Request $request)
    {
        return view('auth.login', ['portal' => $this->portalConfig($request)]);
    }

    /**
     * Memproses login pengguna (Nasabah / Admin).
     */
    public function login(Request $request)
    {
        $portal = $this->portalConfig($request);

        $credentials = $request->validate([
            'nama_lengkap' => 'required|string',
            'password'     => 'required|string',
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'password.required'     => 'Password wajib diisi.',
        ]);

        $namaLengkap = trim($credentials['nama_lengkap']);

        if (Auth::attempt(['nama_lengkap' => $namaLengkap, 'password' => $credentials['password']])) {
            if ($portal['isAdmin'] && auth()->user()->peran !== 'admin') {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['auth' => 'Akun ini bukan akun Admin. Silakan login melalui portal nasabah.'])
                    ->withInput($request->only('nama_lengkap'));
            }

            $request->session()->regenerate();

            // Simpan plain password ke session untuk sinkronisasi form profil
            $request->session()->put('user_plain_password', $credentials['password']);
            $request->session()->forget('gadai_sukses_info');

            return redirect()->intended(
                auth()->user()->peran === 'admin'
                    ? route('admin.dashboard')
                    : route('user.dashboard')
            );
        }

        return back()
            ->withErrors(['auth' => 'Nama Lengkap atau Password salah.'])
            ->withInput($request->only('nama_lengkap'));
    }

    /**
     * Menampilkan halaman pendaftaran akun (Nasabah / Admin).
     */
    public function showRegister(Request $request)
    {
        return view('auth.register', ['portal' => $this->portalConfig($request)]);
    }

    /**
     * Memproses pendaftaran akun baru (Nasabah / Admin sesuai portal).
     */
    public function register(Request $request)
    {
        $portal = $this->portalConfig($request);

        $request->merge([
            'nama_lengkap' => trim((string) $request->input('nama_lengkap')),
            'nomor_wa'     => NomorWa::normalisasi($request->input('nomor_wa')),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\s.\'\-]+$/u',
                'unique:pengguna,nama_lengkap',
            ],
            'nomor_wa' => NomorWa::rules(unique: true),
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'nama_lengkap.min'      => 'Nama Lengkap minimal 3 karakter.',
            'nama_lengkap.regex'    => 'Nama Lengkap hanya boleh berisi huruf, spasi, titik, petik, atau strip.',
            'nama_lengkap.unique'   => 'Nama Lengkap sudah terdaftar. Silakan login atau gunakan nama lain.',
            'nomor_wa.required'     => 'Nomor WhatsApp wajib diisi.',
            'nomor_wa.regex'        => 'Nomor WhatsApp harus diawali +628 dan hanya berisi angka (contoh: +6281234567890).',
            'nomor_wa.unique'       => 'Nomor WhatsApp sudah terdaftar. Silakan login.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        Pengguna::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'nomor_wa'     => $validated['nomor_wa'],
            'password'     => Hash::make($validated['password']),
            'peran'        => $portal['role'],
        ]);

        $labelPeran = $portal['isAdmin'] ? 'admin' : 'nasabah';

        return redirect()
            ->route($portal['loginRoute'])
            ->with('success', "Pendaftaran {$labelPeran} berhasil! Silakan masuk menggunakan Nama Lengkap dan Password yang Anda buat.")
            ->withInput(['nama_lengkap' => $validated['nama_lengkap']]);
    }

    /**
     * Menampilkan halaman Lupa Password (Nasabah / Admin).
     */
    public function showForgotPassword(Request $request)
    {
        return view('auth.forgot-password', ['portal' => $this->portalConfig($request)]);
    }

    /**
     * Memproses permintaan lupa password dan mengirim instruksi reset via WhatsApp.
     */
    public function sendResetLink(Request $request)
    {
        $portal = $this->portalConfig($request);
        $request->validate(['nomor_wa' => 'required']);

        $nomorWa = NomorWa::normalisasi($request->input('nomor_wa'));
        $query = Pengguna::where('nomor_wa', $nomorWa);

        if ($portal['isAdmin']) {
            $query->where('peran', 'admin');
        }

        $user = $query->first();

        if (!$user) {
            return back()
                ->withErrors(['nomor_wa' => $portal['isAdmin'] ? 'Nomor WhatsApp Admin tidak terdaftar.' : 'Nomor WhatsApp tidak terdaftar.'])
                ->withInput();
        }

        $token = Str::random(60);
        $resetLink = route($portal['resetRoute'], ['token' => $token, 'wa' => $nomorWa]);

        (new LayananWhatsApp())->kirimPesanReset($nomorWa, $user->nama_lengkap, $resetLink);

        return redirect()
            ->route($portal['resetRoute'], ['token' => $token, 'wa' => $nomorWa])
            ->with('status', 'Link reset password telah dikirim ke WhatsApp Anda.');
    }

    /**
     * Menampilkan halaman Reset Password (Nasabah / Admin).
     */
    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', [
            'portal'   => $this->portalConfig($request),
            'token'    => $request->token,
            'nomor_wa' => $request->wa,
        ]);
    }

    /**
     * Memproses penyimpanan password baru dari halaman Reset Password.
     */
    public function resetPassword(Request $request)
    {
        $portal = $this->portalConfig($request);

        $request->validate([
            'nomor_wa' => 'required',
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $nomorWa = NomorWa::normalisasi($request->input('nomor_wa'));
        $query = Pengguna::where('nomor_wa', $nomorWa);

        if ($portal['isAdmin']) {
            $query->where('peran', 'admin');
        }

        $user = $query->first();

        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route($portal['loginRoute'])
                ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
        }

        return back()->withErrors(['error' => 'Gagal memperbarui password.']);
    }

    /**
     * Proses Logout (Admin & Nasabah).
     */
    public function logout(Request $request)
    {
        $wasAdmin = auth()->user()?->peran === 'admin';

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasAdmin ? 'admin.auth.login' : 'admin.login');
    }
}
