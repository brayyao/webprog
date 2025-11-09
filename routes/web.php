<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/categories', [PageController::class, 'categories'])->name('categories');
Route::get('/categories/{id}', [PageController::class, 'detail'])->name('categories.detail');
Route::get('/writers', [PageController::class, 'writers'])->name('writers');
Route::get('/about', [PageController::class, 'about'])->name('about');
