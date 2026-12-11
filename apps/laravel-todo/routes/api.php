<?php

declare(strict_types=1);

use App\Http\Controllers\Api\HealthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class)->name('api.health');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
