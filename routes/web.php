<?php

use App\Http\Controllers\SerpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SerpController::class, 'index'])->name('serp.index');
Route::post('/search', [SerpController::class, 'search'])->name('serp.search');
Route::get('/results', [SerpController::class, 'results'])->name('serp.results');
Route::get('/export', [SerpController::class, 'export'])->name('serp.export');
