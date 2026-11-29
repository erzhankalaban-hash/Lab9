<?php

use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::middleware('permission:manageNews')->group(function () {
    Route::controller(NewsController::class)
        ->prefix('admin/news')
        ->name('news.')
        ->group(function () {
            Route::get('/', 'admin')->name('admin');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{news}/edit', 'edit')->name('edit');
            Route::put('/{news}', 'update')->name('update');
            Route::delete('/{news}', 'destroy')->name('destroy');
        });
});
