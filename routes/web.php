<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GadaiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\AuthController;

// ============================================================
// RUTE AUTENTIKASI (Diarahkan ke Dashboard jika sudah Login)
// ============================================================
Route::middleware(['sudah.login'])->group(function () {
    // Halaman utama (Landing Page)
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Login unified (Admin & Nasabah pakai form yang sama)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');

    // Daftar Akun Nasabah
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');

    // Alur Lupa Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('auth.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('auth.forgot.post');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('auth.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('auth.reset.post');

    // Autentikasi Khusus Admin (Daftar, Login, Lupa Password)
    Route::prefix('admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.auth.login');
        Route::post('/login', [AuthController::class, 'login'])->name('admin.auth.login.post');

        Route::get('/register', [AuthController::class, 'showRegister'])->name('admin.auth.register');
        Route::post('/register', [AuthController::class, 'register'])->name('admin.auth.register.post');

        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('admin.auth.forgot');
        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('admin.auth.forgot.post');
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('admin.auth.reset');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('admin.auth.reset.post');
    });
});

// ============================================================
// ALUR PENGAJUAN GADAI (Tetap Publik, tanpa login)
// ============================================================
Route::prefix('ajukan-gadai')->group(function () {
    Route::get('/', [GadaiController::class, 'buat'])->name('gadai.form');
    Route::post('/simpan', [GadaiController::class, 'simpan'])->name('gadai.simpan');
});

// ============================================================
// ALUR ADMIN DASHBOARD (Hanya bisa diakses oleh Admin)
// ============================================================
Route::prefix('admin')->group(function () {
    Route::middleware(['role:admin'])->group(function () {
        // --- Halaman Dashboard Utama ---
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // --- Halaman Pinjaman Aktif (gadai status=aktif + indikator jatuh tempo) ---
        Route::get('/pinjaman-aktif', [AdminController::class, 'pinjamanAktif'])->name('admin.pinjaman');

        // --- Halaman Riwayat Transaksi (lunas & terlelang) ---
        Route::get('/riwayat', [AdminController::class, 'riwayat'])->name('admin.riwayat');
        Route::get('/riwayat/excel', [AdminController::class, 'exportRiwayatExcel'])->name('admin.riwayat.excel');
        Route::get('/riwayat/pdf', [AdminController::class, 'exportRiwayatPdf'])->name('admin.riwayat.pdf');

        // --- Halaman Seluruh Barang Gadai (semua status, filter lengkap) ---
        Route::get('/barang-gadai', [AdminController::class, 'barangGadai'])->name('admin.barang');

        // --- Halaman Pengaturan (profil admin) ---
        Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('admin.pengaturan');
        Route::post('/pengaturan', [AdminController::class, 'updatePengaturan'])->name('admin.pengaturan.update');

        // --- Halaman Live Chat Admin (daftar nasabah + filter) ---
        Route::get('/live-chat', [AdminController::class, 'liveChat'])->name('admin.chat');
        Route::get('/live-chat/{id}', [AdminController::class, 'chatRoom'])->name('admin.chat.room');
        Route::delete('/live-chat/{id}/hapus', [AdminController::class, 'hapusChat'])->name('admin.chat.hapus');

        // --- API Polling: Ambil pesan terbaru via JS (JSON response) ---
        Route::get('/chat/{id}/pesan', [AdminController::class, 'ambilPesan'])->name('admin.chat.pesan');
        Route::post('/chat/{id}/typing', [AdminController::class, 'updateTyping'])->name('admin.chat.typing');
        Route::patch('/chat/message/{id}/edit', [AdminController::class, 'editPesan'])->name('admin.chat.pesan.edit');
        Route::delete('/chat/message/{id}', [AdminController::class, 'hapusPesan'])->name('admin.chat.pesan.hapus');

        // --- Detail & Manajemen Gadai (yang sudah ada) ---
        Route::get('/gadai/{id}', [AdminController::class, 'detail'])->name('admin.detail');
        Route::post('/gadai/{id}/update', [AdminController::class, 'updateStatus'])->name('admin.update');
        Route::post('/gadai/{id}/pesan', [AdminController::class, 'kirimPesan'])->name('admin.pesan');
        Route::delete('/gadai/{id}', [AdminController::class, 'hapus'])->name('admin.gadai.hapus');

        // --- Logout Admin ---
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    });
});

// ============================================================
// ALUR NASABAH DASHBOARD (Hanya bisa diakses oleh Nasabah)
// ============================================================
Route::middleware(['role:nasabah'])->group(function () {
    // --- Halaman Dashboard Utama ---
    Route::get('/dashboard', [NasabahController::class, 'dashboard'])->name('user.dashboard');

    // --- Halaman Barang Gadai Saya (filter status) ---
    Route::get('/barang-gadai', [NasabahController::class, 'barangGadai'])->name('user.barang');

    // --- Halaman Form Ajukan Gadai Baru ---
    Route::get('/ajukan-gadai', [NasabahController::class, 'ajukanGadai'])->name('user.gadai.buat');

    // --- Halaman Tagihan & Jatuh Tempo ---
    Route::get('/tagihan', [NasabahController::class, 'tagihan'])->name('user.tagihan');
    Route::get('/tagihan/{id}/pdf', [NasabahController::class, 'cetakPdf'])->name('user.tagihan.pdf');

    // --- Halaman Live Chat Nasabah ---
    Route::get('/live-chat', [NasabahController::class, 'liveChat'])->name('user.chat');
    Route::get('/live-chat/{id}', [NasabahController::class, 'chatRoom'])->name('user.chat.room');
    Route::delete('/live-chat/{id}/hapus', [NasabahController::class, 'hapusChat'])->name('user.chat.hapus');

    // --- API Polling: Ambil pesan terbaru via JS (JSON response) ---
    Route::get('/chat/{id}/pesan', [NasabahController::class, 'ambilPesan'])->name('user.chat.pesan');
    Route::post('/chat/{id}/typing', [NasabahController::class, 'updateTyping'])->name('user.chat.typing');
    Route::patch('/chat/message/{id}/edit', [NasabahController::class, 'editPesan'])->name('user.chat.pesan.edit');
    Route::delete('/chat/message/{id}', [NasabahController::class, 'hapusPesan'])->name('user.chat.pesan.hapus');

    // --- Halaman Profil & Keamanan ---
    Route::get('/profil', [NasabahController::class, 'profil'])->name('user.profil');
    Route::post('/profil/update', [NasabahController::class, 'updateProfil'])->name('user.profil.update');

    // --- Detail Barang & Chat (yang sudah ada) ---
    Route::get('/gadai/{id}', [NasabahController::class, 'detail'])->name('user.detail');
    Route::post('/gadai/{id}/pesan', [NasabahController::class, 'kirimPesan'])->name('user.pesan');

    // --- Logout Nasabah ---
    Route::post('/logout', [AuthController::class, 'logout'])->name('nasabah.logout');
});
