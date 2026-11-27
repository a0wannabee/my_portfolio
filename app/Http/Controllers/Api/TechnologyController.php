<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Technology;

class TechnologyController extends Controller
{
    public function index()
    {
        // Pilih kolom yang boleh keluar, dibungkus key data biar sama dengan endpoint lain
        return response()->json([
            'data' => Technology::orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }
}
