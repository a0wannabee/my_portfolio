<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $totalCategories = Category::count();
        $totalTechnologies = Technology::count();
        $totalSkills = Skill::count();

        $publishedProjects = Project::published()->count();
        $draftProjects = Project::draft()->count();

        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        $topSkills = Skill::orderByDesc('level')->take(3)->get();

        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('post.dashboard.index', compact(
            'totalProjects',
            'totalCategories',
            'totalTechnologies',
            'totalSkills',
            'publishedProjects',
            'draftProjects',
            'topSkills',
            'categories',
            'totalMessages',
            'unreadMessages'
        ));
    }
}
