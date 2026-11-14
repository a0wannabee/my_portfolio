<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProjectTableSeeder extends Seeder
{
    /**
     * Isi 20 portofolio contoh.
     */
    public function run(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('project_technology')->truncate();
            ProjectImage::truncate();
            Project::truncate();
        });

        $technologyIds = Technology::pluck('id');

        for ($i = 1; $i <= 20; $i++) {
            $project = Project::create([
                'title' => 'Portofolio ' . $i,
                'slug' => 'portofolio-' . $i,
                'description' => 'Deskripsi untuk portofolio ' . $i,
                'status' => $i % 2 === 0 ? 'published' : 'draft',
                'category_id' => Category::inRandomOrder()->value('id'),
            ]);

            if ($technologyIds->isNotEmpty()) {
                $project->technologies()->attach(
                    $technologyIds->random(min(rand(1, 3), $technologyIds->count()))
                );
            }
        }
    }
}
