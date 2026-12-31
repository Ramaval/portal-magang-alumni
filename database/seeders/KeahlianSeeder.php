<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KeahlianSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $keahlians = [
            'PHP',
            'Laravel',
            'Java',
            'MySQL',
            'JavaScript',
            'React.js',
            'Tailwind CSS',
            'Git',
            'Docker',
            'REST API',
        ];

        foreach ($keahlians as $nama) {
            DB::table('keahlians')->updateOrInsert(
                ['nama' => $nama],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
