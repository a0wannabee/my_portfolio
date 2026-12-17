<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tanpa factory: Faker hanya ada di require-dev, sedangkan image Docker memakai --no-dev
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Akun admin untuk login (password wajib di-hash)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // RandomProjectSeeder (25 data acak via factory) bisa dijalankan terpisah:
        // php artisan db:seed --class=RandomProjectSeeder
        $this->call([
            CategorySeeder::class,
            TechnologySeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
            EducationSeeder::class,
            CvPortfolioSeeder::class,
        ]);
    }
}
