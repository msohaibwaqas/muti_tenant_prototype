<?php

use Illuminate\Support\Facades\Route;
use Modules\Specialized\Http\Controllers\SpecializedController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('specializeds', SpecializedController::class)->names('specialized');
});
