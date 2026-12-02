<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Latihan P11: search di beberapa kolom + filter status, dibangun dengan when()
        $query = Project::with('category')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when(in_array($request->status, ['draft', 'published'], true), fn ($q) =>
                $q->where('status', $request->status));

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [5, 10, 25], true)) {
            $perPage = 10;
        }

        $projects = $query->latest()->orderByDesc('id')->paginate($perPage)->withQueryString();

        $totalProjects = Project::count();
        $publishedProjects = Project::published()->count();
        $trashedProjects = Project::onlyTrashed()->count();
        $latestProject = Project::latest()->orderByDesc('id')->first();

        return view('post.projects.index', compact(
            'projects',
            'totalProjects',
            'publishedProjects',
            'trashedProjects',
            'latestProject',
            'perPage'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('post.projects.create', compact('categories', 'technologies'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate($this->rules());

        if ($request->hasFile('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        // Str::slug('Laravel Blog') = 'laravel-blog'
        $validatedData['slug'] = Str::slug($validatedData['title']);
        $validatedData['is_featured'] = $request->boolean('is_featured');

        // technologies bukan kolom projects, jadi dikeluarkan dulu sebelum create()
        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        $project = Project::create($validatedData);
        $project->technologies()->attach($technologyIds);

        // P13: data project berubah, hapus cache project unggulan
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Data proyek berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project)
    {
        $validatedData = $request->validate($this->rules($project));

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $validatedData['is_featured'] = $request->boolean('is_featured');

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        $project->update($validatedData);
        // sync(): yang tidak dicentang dilepas, yang baru dicentang ditambah
        $project->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project Berhasil Diperbarui!');
    }

    // Aturan validasi dipakai bersama oleh store() dan update()
    private function rules(?Project $project = null): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:200', Rule::unique('projects', 'title')->ignore($project?->id)],
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
        ];
    }

    // Menampilkan Halaman Detail Project
    public function show(Project $project)
    {
        $project->load('images', 'category', 'technologies');

        return view('post.projects.show', compact('project'));
    }

    // Menampilkan Halaman Form Edit Project
    public function edit(Project $project)
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();
        $project->load('technologies');

        return view('post.projects.edit', compact('project', 'categories', 'technologies'));
    }

    // Menghapus Project (soft delete, pindah ke trash)
    public function destroy(Project $project)
    {
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project dipindahkan ke trash.');
    }

    // Menampilkan Project yang sudah di-soft delete
    public function trash()
    {
        $projects = Project::onlyTrashed()->latest('deleted_at')->paginate(10);

        return view('post.projects.trash', compact('projects'));
    }

    // Mengembalikan Project dari trash
    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.trash')->with('success', 'Project berhasil dipulihkan.');
    }

    // Menghapus Project secara permanen
    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()->with('images')->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->technologies()->detach();
        $project->forceDelete();

        return redirect()->route('post.projects.trash')->with('success', 'Project berhasil dihapus permanen.');
    }
}