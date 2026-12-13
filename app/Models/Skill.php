<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level'];

    // P13: belum ada SkillController di web, jadi invalidation dipasang di model
    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('portfolio.skills');

        static::saved($forget);
        static::deleted($forget);
    }
}
