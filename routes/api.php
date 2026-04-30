<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DiseaseApiController;

Route::name('api.')->group(function () {
    Route::apiResource('diseases', DiseaseApiController::class);
});
