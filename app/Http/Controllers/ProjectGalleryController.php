<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    // Upload banyak gambar sekaligus ke gallery project
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Latihan: total gambar per project maksimal 10 (yang sudah ada + yang baru)
        if ($project->images()->count() + count($request->file('images')) > 10) {
            return back()->withErrors(['images' => 'Maksimal 10 gambar per project.']);
        }

        $urutan = (int) $project->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                // Wajib disk 'public' agar bisa dibuka lewat URL
                'image' => $file->store('projects/gallery', 'public'),
                'sort_order' => ++$urutan,
            ]);
        }

        return back()->with('success', 'Gambar gallery berhasil ditambahkan.');
    }

    // Latihan: edit caption satu gambar gallery
    public function update(Request $request, Project $project, ProjectImage $image)
    {
        // Pastikan gambar benar milik project ini
        abort_if($image->project_id !== $project->id, 404);

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $image->update($validated);

        return back()->with('success', 'Caption berhasil diperbarui.');
    }

    // Hapus satu gambar gallery: file fisik dulu, lalu baris database
    public function destroy(Project $project, ProjectImage $image)
    {
        // Pastikan gambar benar milik project ini
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
