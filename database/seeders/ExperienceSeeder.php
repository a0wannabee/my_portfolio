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
                'title' => 'Human Resources',
                'organization' => 'ASSETS (Association of Software Engineering Technology Students)',
                'period' => '2025 - sekarang',
                'description' => 'Mengelola pengembangan internal dan sumber daya mahasiswa di Program Studi Teknologi Rekayasa Perangkat Lunak.',
            ],
            [
                'title' => 'Anggota',
                'organization' => 'UXGAMA KOMATIK',
                'period' => '2025 - sekarang',
                'description' => 'Aktif di komunitas UI/UX untuk meningkatkan standar visual dan pengalaman pengguna aplikasi.',
            ],
            [
                'title' => 'UI Designer',
                'organization' => 'Fakultas Sihir UGM (proyek mata kuliah pengembangan game)',
                'period' => '2025',
                'description' => 'Merancang layar antarmuka game pada proyek akhir semester.',
            ],
            [
                'title' => 'Project Portfolio Laravel',
                'organization' => 'Praktikum Pemrograman Web Lanjut',
                'period' => '2026',
                'description' => 'Membangun website portfolio dengan Laravel: CRUD project, autentikasi, dashboard, upload, REST API, cache, queue, dan testing.',
            ],
        ];

        // updateOrCreate: aman dijalankan berulang, tidak menggandakan data
        foreach ($data as $row) {
            Experience::updateOrCreate(['title' => $row['title']], $row);
        }
    }
}
