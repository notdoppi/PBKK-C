<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Route::get('/halo', function () {
    return 'halo, bro';
});

Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
