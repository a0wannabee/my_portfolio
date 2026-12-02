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
            ['period' => '2025 - sekarang', 'description' => 'Sekolah Vokasi, Universitas Gadjah Mada']
        );
    }
}
