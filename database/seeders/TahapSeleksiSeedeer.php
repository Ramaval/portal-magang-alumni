<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class TahapSeleksiSeedeer extends Seeder
{

    public function run(): void
    {
        $now = now();
        $tahaps =[
           ['nama' => 'Administrasi', 'urutan' => 1, 'jenis' => 'seleksi', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Tes Teknis',     'urutan' => 2, 'jenis' => 'seleksi', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Wawancara',      'urutan' => 3, 'jenis' => 'seleksi', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Diterima',       'urutan' => 4, 'jenis' => 'hasil',   'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ditolak',        'urutan' => 5, 'jenis' => 'hasil',   'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('tahap_seleksis')->insert($tahaps);
    }
}
