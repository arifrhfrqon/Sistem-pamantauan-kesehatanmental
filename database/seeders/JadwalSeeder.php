<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwals')->insert([
        [
            'nip' => '119002',
            'nama_pembimbing' => 'M. Athoilah',
            'sesi' => 'Pagi',
            'ruangan' => 'a',
        ],
        [
            'nip' => '119001',
            'nama_pembimbing' => 'Uswatun Hasanah',
            'sesi' => 'Siang',
            'ruangan' => 'b',
        ],
        [
            'nip' => '119003',
            'nama_pembimbing' => 'Thoriq Amanilah',
            'sesi' => 'Sore',
            'ruangan' => 'c',
        ],
        [
            'nip' => '119004',
            'nama_pembimbing' => 'Siti Zubaidah',
            'sesi' => 'Malam',
            'ruangan' => 'd',
        ],

        ]);
    }
}
