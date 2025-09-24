<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpaceXController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/launches', [SpaceXController::class, 'index'])->name('launches.index');
Route::get('/launches/{id}', [SpaceXController::class, 'show'])->name('launches.show');