<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    // P13: data yang jarang berubah dan sama untuk semua pengunjung di-cache
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()->take(6)->get());

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get());

        return view('home', compact('featured', 'skills'));
    }

    public function experience()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderByDesc('period')->get());

        return view('experience', compact('experiences'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderByDesc('period')->get());

        return view('education', compact('educations'));
    }

    public function index(Request $request)
    {
        // Query dibangun bertahap, baru dijalankan sekali saat paginate()
        $query = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            // Latihan: filter technology lewat relasi many-to-many
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest()->orderBy('id');
                break;
            case 'az':
                $query->orderBy('title');
                break;
            // Latihan: sort berdasarkan project_date, yang belum punya tanggal ditaruh paling akhir
            case 'tanggal':
                $query->orderByRaw('project_date IS NULL')->orderByDesc('project_date');
                break;
            default:
                $query->latest()->orderByDesc('id');
        }

        $projects = $query->paginate(9)->withQueryString();

        // Hanya daftar kategori yang di-cache, query search/filter di atas tetap dinamis
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());
        $technologies = Technology::orderBy('name')->get();

        return view('portfolio.projects', compact('projects', 'categories', 'technologies'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies', 'images']);

        return view('portfolio.show', compact('project'));
    }
}
