<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Technology extends Model
{
    protected $fillable = ['name', 'slug'];

    // Slug otomatis dari name, dipakai untuk filter di URL
    protected static function booted(): void
    {
        static::saving(function (Technology $model) {
            if (! $model->slug || $model->isDirty('name')) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}
