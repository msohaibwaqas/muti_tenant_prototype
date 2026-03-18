<?php

use Illuminate\Support\Facades\Route;
use Modules\Specialized\Http\Controllers\SpecializedController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('specializeds', SpecializedController::class)->names('specialized');
});
