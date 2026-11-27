<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        // withCount menambah atribut projects_count di tiap kategori
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return CategoryResource::collection($categories);
    }
}
