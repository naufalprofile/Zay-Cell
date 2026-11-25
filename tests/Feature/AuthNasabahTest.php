<?php

namespace Tests\Feature;

use App\Models\PengajuanGadai;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthNasabahTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_daftar_dapat_diakses_tanpa_cdn(): void
    {
        $loginResponse = $this->get(route('admin.login'));
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('Masukkan Password Anda');
        $loginResponse->assertDontSee('6 Digit Terakhir NIK');
        $loginResponse->assertDontSee('fonts.googleapis.com');
        $loginResponse->assertDontSee('cdn.jsdelivr.net');

        $registerResponse = $this->get(route('auth.register'));
        $registerResponse->assertStatus(200);
        $registerResponse->assertSee('Daftar Akun Nasabah');
        $registerResponse->assertDontSee('fonts.googleapis.com');
        $registerResponse->assertDontSee('cdn.jsdelivr.net');
    }

    public function test_nasabah_dapat_mendaftar_dan_login_dengan_password_hasil_daftar(): void
    {
        $response = $this->post(route('auth.register.post'), [
            'nama_lengkap'          => 'Budi Santoso',
            'nomor_wa'              => '081234567890',
            'password'              => 'RahasiaZay99',
            'password_confirmation' => 'RahasiaZay99',
        ]);

        $response->assertRedirect(route('admin.login'));

        $user = Pengguna::where('nomor_wa', '+6281234567890')->first();
        $this->assertNotNull($user);
        $this->assertSame('Budi Santoso', $user->nama_lengkap);
        $this->assertSame('nasabah', $user->peran);
        $this->assertTrue(Hash::check('RahasiaZay99', $user->password));

        $loginResponse = $this->post(route('admin.login.post'), [
            'nama_lengkap' => 'Budi Santoso',
            'password'     => 'RahasiaZay99',
        ]);

        $loginResponse->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengajuan_gadai_tidak_lagi_membuat_password_dari_nik_untuk_tamu_belum_daftar(): void
    {
        Storage::fake('public');

        $response = $this->postJson(route('gadai.simpan'), [
            'nama_lengkap'  => 'Siti Aminah',
            'nomor_wa'      => '081299998888',
            'nik'           => '3201010101990001',
            'alamat'        => 'Jalan Mawar Nomor 12 Bogor',
            'deskripsi'     => 'iPhone 14 Pro 256GB kondisi mulus fullset',
            'foto_ktp'      => UploadedFile::fake()->image('ktp.jpg'),
            'foto_barang_1' => UploadedFile::fake()->image('b1.jpg'),
            'foto_barang_2' => UploadedFile::fake()->image('b2.jpg'),
            'foto_barang_3' => UploadedFile::fake()->image('b3.jpg'),
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('pengguna', ['nomor_wa' => '+6281299998888']);
    }

    public function test_nasabah_yang_sudah_daftar_dapat_mengajukan_gadai_dan_password_tetap_hasil_daftar(): void
    {
        Storage::fake('public');

        $nasabah = Pengguna::create([
            'nama_lengkap' => 'Dewi Lestari',
            'nomor_wa'     => '+6281355556666',
            'password'     => Hash::make('PasswordDaftar123'),
            'peran'        => 'nasabah',
        ]);

        $response = $this->postJson(route('gadai.simpan'), [
            'nama_lengkap'  => 'Dewi Lestari',
            'nomor_wa'      => '081355556666',
            'nik'           => '3201010101999999',
            'alamat'        => 'Jalan Melati Nomor 8 Bogor',
            'deskripsi'     => 'MacBook Air M2 256GB mulus lengkap box',
            'foto_ktp'      => UploadedFile::fake()->image('ktp.jpg'),
            'foto_barang_1' => UploadedFile::fake()->image('b1.jpg'),
            'foto_barang_2' => UploadedFile::fake()->image('b2.jpg'),
            'foto_barang_3' => UploadedFile::fake()->image('b3.jpg'),
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $nasabah->refresh();
        $this->assertTrue(Hash::check('PasswordDaftar123', $nasabah->password));
        $this->assertFalse(Hash::check('999999', $nasabah->password));
        $this->assertEquals(1, PengajuanGadai::where('id_pengguna', $nasabah->id)->count());
    }
}
