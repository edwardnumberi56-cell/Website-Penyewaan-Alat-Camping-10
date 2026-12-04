<?php

use App\Http\Controllers\Api\AlatController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function (): void {
    Route::apiResource('alats', AlatController::class)->only(['index', 'show']);
});
