<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    // updateOrCreate: kalau skill sudah ada, level-nya diperbarui
    public function run(): void
    {
        $skills = [
            'HTML & CSS' => 90,
            'PHP' => 80,
            'Laravel' => 75,
            'JavaScript' => 70,
            'MySQL' => 75,
            'Git & GitHub' => 70,
            'UI Design (Figma)' => 60,
        ];

        foreach ($skills as $name => $level) {
            Skill::updateOrCreate(['name' => $name], ['level' => $level]);
        }
    }
}
