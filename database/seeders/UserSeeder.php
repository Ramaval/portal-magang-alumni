<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        // akun admin
        User::create([
            'name' => 'Admin Portal',
            'email' => 'admin@portal.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // akun perusahaan + Profil Perusahaan

        $userPerusahaan = User::create([
            'name' => 'HRD Tech Nusantara',
            'email' => 'hrd@perusahaan.test',
            'password' => Hash::make('password'),
            'role' => 'perusahaan',
        ]);

        DB::table('perusahaan')->insert([
            'user_id' => $userPerusahaan->id,
            'nama' => 'PT Tech Nusantara',
            'deskripsi' => 'perusahaan teknologi dan pengembangan perangkat lunak',
            'bidang' => 'teknologi informasi',
            'alamat' => 'JL,sudirman No.10',
            'kota' => 'jember',
            'website' =>'https//fasfnsfsfsf.com',
            'terverifikasi' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userPelamar = User::create([
            'name' => 'Noval Ramadhan',
            'email' => 'nv@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar',
        ]);

        DB::table('pelamars')->insert([
            'user_id' => $userPelamar->id,
            'nim' => '2410651061',
            'program_studi' => 'teknik informatika',
            'angkatan' => 2024,
            'status' => 'mahasiswa',
            'telepon' => '082245890637',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
