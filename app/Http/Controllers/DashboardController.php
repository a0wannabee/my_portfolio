<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        // P13: status cache per key (Cache::has) dan jumlah job di antrean
        $cacheStatus = collect(CacheController::KEYS)
            ->mapWithKeys(fn ($key) => [$key => Cache::has($key)]);

        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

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
            'unreadMessages',
            'cacheStatus',
            'pendingJobs',
            'failedJobs'
        ));
    }
}
