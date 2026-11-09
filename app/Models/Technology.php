<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $fillable = ['name'];

    // Satu teknologi dipakai banyak project (pivot project_technology)
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}
