<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'status',
        'category_id',
        'thumbnail',
    ];

    // Slug dibuat otomatis dari judul saat project dibuat atau judulnya diubah
    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if (! $project->slug || $project->isDirty('title')) {
                $project->slug = static::uniqueSlug($project->title, $project->id);
            }
        });
    }

    // Slug unik: "judul-project", kalau sudah dipakai jadi "judul-project-2", dst
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    // Project punya banyak gambar gallery
    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    // Project milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Project pakai banyak teknologi (pivot project_technology)
    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

    // Scope: project yang dibuat hari ini
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', today());
    }

    // Scope: project dengan judul mengandung kata tertentu
    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        return $query->where('title', 'like', "%{$keyword}%");
    }

    // Scope: project dengan status 'published'
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    // Scope: project dengan status 'draft'
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }
}