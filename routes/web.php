<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DiseaseController;

Route::get('/', [PageController::class, 'home']);
Route::resource('diseases', DiseaseController::class);
