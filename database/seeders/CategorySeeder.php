<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    // firstOrCreate agar aman dijalankan berulang (tidak dobel)
    public function run(): void
    {
        $categories = ['Web App', 'Mobile App', 'Desktop App', 'UI/UX Design', 'Data & Dashboard'];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
