<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PortfolioController extends Controller
{
    // Halaman publik: hanya project published, lengkap dengan gallery
    public function index()
    {
        $projects = Project::published()
            ->with('images')
            ->latest()
            ->orderByDesc('id')
            ->paginate(6);

        return view('portfolio.projects', compact('projects'));
    }

    // Latihan: detail project publik /projects/{slug}
    public function show(Project $project)
    {
        // Project draft tidak boleh dibuka publik
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies', 'images']);

        return view('portfolio.show', compact('project'));
    }
}
