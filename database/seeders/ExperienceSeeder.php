<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title' => 'Project Portfolio Laravel',
                'organization' => 'Praktikum Pemrograman Web 2',
                'period' => '2026',
                'description' => 'Membangun website portfolio dengan Laravel: CRUD project, autentikasi, dashboard, upload thumbnail, dan gallery.',
            ],
            [
                'title' => 'Tugas Kuliah Pemrograman Web',
                'organization' => 'D-IV Teknologi Rekayasa Perangkat Lunak',
                'period' => '2025',
                'description' => 'Membuat halaman web statis dengan HTML dan CSS sebagai dasar sebelum memakai framework.',
            ],
        ];

        // updateOrCreate: aman dijalankan berulang, tidak menggandakan data
        foreach ($data as $row) {
            Experience::updateOrCreate(['title' => $row['title']], $row);
        }
    }
}
