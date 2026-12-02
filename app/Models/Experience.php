<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    protected $fillable = ['title', 'organization', 'period', 'description'];

    // P13: belum ada controller admin di web, invalidation dipasang di model
    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('portfolio.experiences');

        static::saved($forget);
        static::deleted($forget);
    }
}
