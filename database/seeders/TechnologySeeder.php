<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = ['Laravel', 'PHP', 'MySQL', 'SQLite', 'JavaScript', 'Bootstrap', 'Tailwind CSS', 'Flutter', 'Figma', 'Arduino', 'Docker', 'Blade'];

        foreach ($technologies as $name) {
            // slug diisi manual karena DatabaseSeeder memakai WithoutModelEvents
            Technology::updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}
