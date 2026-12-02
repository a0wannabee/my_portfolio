<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class CacheController extends Controller
{
    // Daftar key cache portfolio. Dipakai widget dashboard dan tombol bersihkan.
    public const KEYS = [
        'portfolio.featured',
        'portfolio.categories',
        'portfolio.skills',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    // Hanya hapus key portfolio, BUKAN cache:clear (counter throttle ikut hilang)
    public function clear()
    {
        foreach (self::KEYS as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache portfolio dibersihkan.');
    }
}
