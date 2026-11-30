<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    require __DIR__ . '/protected.php';
    require __DIR__ . '/protected_news.php';
    require __DIR__ . '/users_admin.php';
});

require __DIR__ . '/public.php';
require __DIR__ . '/auth.php';
