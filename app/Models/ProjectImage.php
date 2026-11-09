<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectImage extends Model
{
    protected $fillable = ['project_id', 'image', 'caption', 'sort_order'];

    // Pastikan project_id selalu integer agar perbandingan !== di controller aman di semua driver database
    protected $casts = [
        'project_id' => 'integer',
    ];

    // Gambar ini milik satu project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
