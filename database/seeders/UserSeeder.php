<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::updateOrCreate(
            ['email' => 'admin@portal.test'],
            [
                'name' => 'Admin Portal',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Akun perusahaan + profil perusahaan
        $userPerusahaan = User::updateOrCreate(
            ['email' => 'hrd@perusahaan.test'],
            [
                'name' => 'HRD Tech Nusantara',
                'password' => Hash::make('password'),
                'role' => 'perusahaan',
            ]
        );

        DB::table('perusahaan')->updateOrInsert(
            ['user_id' => $userPerusahaan->id],
            [
                'nama' => 'PT Tech Nusantara',
                'deskripsi' => 'Perusahaan teknologi dan pengembangan perangkat lunak',
                'bidang' => 'Teknologi Informasi',
                'alamat' => 'Jl. Sudirman No. 10',
                'kota' => 'Jember',
                'website' => 'https://technusantara.test',
                'terverifikasi' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Akun pelamar + profil pelamar
        $userPelamar = User::updateOrCreate(
            ['email' => 'pelamar@portal.test'],
            [
                'name' => 'Pelamar Contoh',
                'password' => Hash::make('password'),
                'role' => 'pelamar',
            ]
        );

        DB::table('pelamars')->updateOrInsert(
            ['user_id' => $userPelamar->id],
            [
                'nim' => '2410650001',
                'program_studi' => 'Teknik Informatika',
                'angkatan' => 2024,
                'status' => 'mahasiswa',
                'telepon' => '081234567890',
                'bio' => 'Mahasiswa aktif minat pengembangan web.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
