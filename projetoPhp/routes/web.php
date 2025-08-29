<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\SobreController;

Route::get('/sobre', [SobreController::class, 'index']);
