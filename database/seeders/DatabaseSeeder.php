<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Default 3 Role
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@peminjaman.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $petugas = User::firstOrCreate(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas Lab',
                'email' => 'petugas@peminjaman.test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]
        );

        $peminjam = User::firstOrCreate(
            ['username' => 'peminjam'],
            [
                'name' => 'Siswa Peminjam',
                'email' => 'peminjam@peminjaman.test',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'email_verified_at' => now(),
            ]
        );

        // 2. Kategori Contoh
        $katElektronik = Kategori::firstOrCreate(
            ['nama_kategori' => 'Elektronika'],
            ['kode_kategori' => 'ELK']
        );
        $katMekanik = Kategori::firstOrCreate(
            ['nama_kategori' => 'Perkakas Mekanik'],
            ['kode_kategori' => 'MEK']
        );
        $katUkur = Kategori::firstOrCreate(
            ['nama_kategori' => 'Alat Ukur'],
            ['kode_kategori' => 'UKR']
        );

        // 3. Alat Contoh dengan Kode Hierarki [KATEGORI][NO_BARANG][NO_UNIT]
        Alat::firstOrCreate(
            ['kode_alat' => 'UKR1001'],
            [
                'nama_alat' => 'Multimeter Digital Sanwa',
                'kategori_id' => $katUkur->id,
                'nomor_barang' => 1,
                'nomor_unit' => 1,
                'stok' => 10,
                'kondisi' => 'baik',
            ]
        );
        Alat::firstOrCreate(
            ['kode_alat' => 'UKR2001'],
            [
                'nama_alat' => 'Osiloskop Rigol 100MHz',
                'kategori_id' => $katUkur->id,
                'nomor_barang' => 2,
                'nomor_unit' => 1,
                'stok' => 5,
                'kondisi' => 'baik',
            ]
        );
        Alat::firstOrCreate(
            ['kode_alat' => 'ELK1001'],
            [
                'nama_alat' => 'Solder Station Quick 936A',
                'kategori_id' => $katElektronik->id,
                'nomor_barang' => 1,
                'nomor_unit' => 1,
                'stok' => 15,
                'kondisi' => 'baik',
            ]
        );
        Alat::firstOrCreate(
            ['kode_alat' => 'MEK1001'],
            [
                'nama_alat' => 'Bor Duduk Mini Bosch',
                'kategori_id' => $katMekanik->id,
                'nomor_barang' => 1,
                'nomor_unit' => 1,
                'stok' => 4,
                'kondisi' => 'baik',
            ]
        );
        Alat::firstOrCreate(
            ['kode_alat' => 'MEK2001'],
            [
                'nama_alat' => 'Tang Crimping RJ45 & Terminal',
                'kategori_id' => $katMekanik->id,
                'nomor_barang' => 2,
                'nomor_unit' => 1,
                'stok' => 8,
                'kondisi' => 'baik',
            ]
        );
        Alat::firstOrCreate(
            ['kode_alat' => 'ELK2001'],
            [
                'nama_alat' => 'Power Supply DC Variabel 30V 5A',
                'kategori_id' => $katElektronik->id,
                'nomor_barang' => 2,
                'nomor_unit' => 1,
                'stok' => 6,
                'kondisi' => 'baik',
            ]
        );

        // 4. Log Aktivitas Awal
        LogAktivitas::create([
            'user_id' => $admin->id,
            'aktivitas' => 'Inisialisasi sistem peminjaman alat & data master awal.',
            'created_at' => now(),
        ]);
    }
}
