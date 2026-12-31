<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;


class KeahlianSeeder extends Seeder
{
    
    public function run(): void
    {
        $now = now();

        $keahlians =[
            ['nama' => 'PHP'            ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Laravel'        ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Java'           ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Mysql'          ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'JavaScript'     ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'React.js'       ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Tailwind CSS'   ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Git'            ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Docker'         ,'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'REST API'       ,'created_at' => $now, 'updated_at' => $now]
        ];
        DB::table('keahlians')->insert($keahlians);
    }
}
