<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/institutions', [InstitutionController::class, 'index']);
Route::get('/institutions/inactive', [InstitutionController::class, 'inactiveIndex']);
Route::get('/institutions/{institution:id}', [InstitutionController::class, 'show']);

Route::get('/works', [WorkController::class, 'index']);
Route::get('/works/{work:isbn}', [WorkController::class, 'show']);

Route::post('/isbn-verify', [WorkController::class, 'isbnVerify']);
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/institutions', [InstitutionController::class, 'store']);
    Route::put('/institutions/{institution:id}', [InstitutionController::class, 'update']);
    Route::patch('/institutions/{institution:id}/disable', [InstitutionController::class, 'disable']);

    Route::post('/works', [WorkController::class, 'store']);
    Route::put('/works/{work:isbn}', [WorkController::class, 'update']);
    Route::delete('/works/{work:isbn}', [WorkController::class, 'destroy']);
    Route::patch('/works/{work:isbn}/hide', [WorkController::class, 'hide']);
    Route::post('/works/{work:isbn}/image', [WorkController::class, 'uploadImage']);
});
