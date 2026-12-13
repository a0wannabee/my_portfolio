<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Web App', 'Mobile App', 'Desktop App', 'UI/UX Design', 'Data & Dashboard', 'Game UI', 'IoT & Riset', 'Praktikum'];

        foreach ($categories as $name) {
            // slug diisi manual karena DatabaseSeeder memakai WithoutModelEvents
            Category::updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}
