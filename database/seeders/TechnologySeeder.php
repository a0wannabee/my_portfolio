<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    // firstOrCreate agar aman dijalankan berulang (tidak dobel)
    public function run(): void
    {
        $technologies = ['Laravel', 'PHP', 'MySQL', 'SQLite', 'JavaScript', 'Bootstrap', 'Tailwind CSS', 'Flutter'];

        foreach ($technologies as $name) {
            Technology::firstOrCreate(['name' => $name]);
        }
    }
}
