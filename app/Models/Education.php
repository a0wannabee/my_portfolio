<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = ['institution', 'program', 'period', 'description'];

    // P13: belum ada controller admin di web, invalidation dipasang di model
    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('portfolio.educations');

        static::saved($forget);
        static::deleted($forget);
    }
}
