<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        // slug dibuat otomatis oleh model (event saving), jadi cukup name
        return [
            'name' => fake()->unique()->words(2, true),
        ];
    }
}
