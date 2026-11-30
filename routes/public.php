<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::resource('players', PlayerController::class)->only(['index', 'show']);
Route::resource('tournaments', TournamentController::class)->only(['index']);

Route::middleware(['auth', 'can:viewStats'])->group(function () {
    Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
    Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
    Route::get('/stats/popular', [StatsController::class, 'popular'])->name('stats.popular');
});

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])
    ->whereNumber('news')
    ->name('news.show');
