<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/catalog/{category_slug}', [PageController::class, 'category']);
Route::get('/catalog/{category_slug}/{product_slug}', [PageController::class, 'categoryProduct']);

Auth::routes();

