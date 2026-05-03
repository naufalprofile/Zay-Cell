<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan database seeder untuk membuat akun Admin default.
     * faham!!!!!!!!!!
     */
    public function run(): void
    {
        // Membuat data admin pertama secara profesional
        Pengguna::create([
            'nama_lengkap' => 'admin', // Gunakan 'admin' untuk login di kolom Nama Lengkap
            'nomor_wa' => '081234567890', // Nomor WA placeholder
            'password' => Hash::make('123456'), // PIN 6 Digit standar untuk memudahkan audit
            'peran' => 'admin', // Sangat penting agar lolos Middleware RBAC
        ]);
    }
}
