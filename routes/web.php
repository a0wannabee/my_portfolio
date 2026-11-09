<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;

// Halaman publik, bisa dibuka tanpa login
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/education', function () {
    return view('education');
})->name('education');

Route::get('/experience', function () {
    return view('experience');
})->name('experience');

// Daftar project publik (hanya yang published) + gallery
Route::get('/projects', [PortfolioController::class, 'index'])->name('portfolio.index');
// Detail project publik berdasarkan slug
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Wajib login: URL /post/..., nama route post.* (sesuai modul)
Route::prefix('post')->name('post.')->middleware('auth')->group(function () {
    // Dashboard ringkasan data, bisa dibuka semua user yang login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile-saya', function () {
        return view('post.profile-saya');
    })->name('profile.saya');
    // Upload foto profil
    Route::patch('/profile-saya/avatar', [AvatarController::class, 'update'])->name('profile.avatar');

    // Kelola project hanya untuk admin (auth dulu, baru admin)
    Route::middleware('admin')->group(function () {
        // Rute Trash (soft delete) harus didaftarkan sebelum resource agar tidak bentrok dengan projects/{project}
        Route::get('/projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
        Route::patch('/projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::delete('/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.force-delete');

        // Mengubah rute projects agar terhubung ke ProjectController (Mendukung Index, Create, Store, Show, Edit, Update, Destroy)
        Route::resource('projects', ProjectController::class);

        // Gallery project: upload banyak gambar, edit caption, dan hapus per gambar
        Route::post('/projects/{project}/images', [ProjectGalleryController::class, 'store'])->name('projects.images.store');
        Route::put('/projects/{project}/images/{image}', [ProjectGalleryController::class, 'update'])->name('projects.images.update');
        Route::delete('/projects/{project}/images/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.images.destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
