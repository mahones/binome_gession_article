<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])->middleware('auth')->name('categories.create');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])->middleware('auth')->name('categories.store');
Route::get('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{category}/edit', [App\Http\Controllers\CategoryController::class, 'edit'])->middleware('auth')->name('categories.edit');
Route::put('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'update'])->middleware('auth')->name('categories.update');
Route::delete('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'destroy'])->middleware('auth')->name('categories.destroy');

Route::get('/', [App\Http\Controllers\ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [App\Http\Controllers\ArticleController::class, 'create'])->middleware('auth')->name('articles.create');
Route::post('/articles', [App\Http\Controllers\ArticleController::class, 'store'])->middleware('auth')->name('articles.store');
Route::get('/articles/{article}', [App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');
Route::get('/articles/{article}/edit', [App\Http\Controllers\ArticleController::class, 'edit'])->middleware('auth')->name('articles.edit');
Route::put('/articles/{article}', [App\Http\Controllers\ArticleController::class, 'update'])->middleware('auth')->name('articles.update');
Route::delete('/articles/{article}', [App\Http\Controllers\ArticleController::class, 'destroy'])->middleware('auth')->name('articles.destroy');

require __DIR__.'/auth.php';
