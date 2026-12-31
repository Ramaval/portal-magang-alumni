<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahapSeleksiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $tahaps = [
            ['nama' => 'Administrasi', 'urutan' => 1, 'jenis' => 'seleksi'],
            ['nama' => 'Tes Teknis', 'urutan' => 2, 'jenis' => 'seleksi'],
            ['nama' => 'Wawancara', 'urutan' => 3, 'jenis' => 'seleksi'],
            ['nama' => 'Diterima', 'urutan' => 4, 'jenis' => 'hasil'],
            ['nama' => 'Ditolak', 'urutan' => 5, 'jenis' => 'hasil'],
        ];

        foreach ($tahaps as $tahap) {
            DB::table('tahap_seleksis')->updateOrInsert(
                ['urutan' => $tahap['urutan']],
                [
                    'nama' => $tahap['nama'],
                    'jenis' => $tahap['jenis'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
