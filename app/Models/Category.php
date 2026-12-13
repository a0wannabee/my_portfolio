<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    // Slug otomatis dari name, dipakai untuk filter di URL
    protected static function booted(): void
    {
        static::saving(function (Category $model) {
            if (! $model->slug || $model->isDirty('name')) {
                $model->slug = Str::slug($model->name);
            }
        });

        // P13: kategori dipakai dropdown DAN card unggulan, jadi dua key dihapus
        $forget = function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured');
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
