<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;

class DashboardController extends Controller
{
    // Ringkasan data untuk halaman dashboard
    public function index()
    {
        // count() langsung dihitung di database, tidak perlu ambil semua data
        $totalProjects = Project::count();
        $totalCategories = Category::count();
        $totalTechnologies = Technology::count();
        $totalSkills = Skill::count();

        // Latihan: Published + Draft harus = Total Projects
        $publishedProjects = Project::published()->count();
        $draftProjects = Project::draft()->count();

        // Latihan: 3 skill dengan level tertinggi
        $topSkills = Skill::orderByDesc('level')->take(3)->get();

        // Latihan: withCount() menghitung project per kategori di database (kolom projects_count)
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('post.dashboard.index', compact(
            'totalProjects',
            'totalCategories',
            'totalTechnologies',
            'totalSkills',
            'publishedProjects',
            'draftProjects',
            'topSkills',
            'categories'
        ));
    }
}
