<?php

use App\Http\Controllers\MapController;
use App\Http\Controllers\TreeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/trees');
});

Route::get('/map', [MapController::class, 'index'])->name('map');
Route::resource('trees', TreeController::class);
