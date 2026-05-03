<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Jalankan seed untuk mengisi tabel pengguna.
     */
    public function run(): void
    {
        // Buat Akun Admin Utama
        \App\Models\Pengguna::updateOrCreate(
            ['nomor_wa' => 'admin_zay'], // Username unik
            [
                'nama_lengkap' => 'Administrator Zay Cell',
                'password'     => \Illuminate\Support\Facades\Hash::make('123456'), // PIN Default
                'peran'        => 'admin',
            ]
        );
    }
}
