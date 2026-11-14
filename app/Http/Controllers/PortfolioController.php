<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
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

        $categories = Category::orderBy('name')->get();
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
