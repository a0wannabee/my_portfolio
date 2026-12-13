<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada', 'program' => 'D-IV Teknologi Rekayasa Perangkat Lunak'],
            ['period' => '2025 - sekarang', 'description' => 'B.Sc. (Applied) Software Engineering Technology, Sekolah Vokasi, Universitas Gadjah Mada.']
        );

        Education::updateOrCreate(
            ['institution' => 'SMAN 1 Muntilan', 'program' => 'Sekolah Menengah Atas'],
            ['period' => '2022 - 2025', 'description' => 'Peserta Olimpiade Sains Nasional (OSN) bidang Kebumian, 2022-2024.']
        );
    }
}
