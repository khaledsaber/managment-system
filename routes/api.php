<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BoardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn (Request $request) => $request->user());

   // viewing — any authenticated user
    Route::apiResource('boards', BoardController::class)->only(['show', 'index']);

     Route::apiResource('boards', BoardController::class)
        ->only(['store', 'update', 'destroy'])
        ->middleware('admin');
    
    Route::post('boards/bulk-delete', [BoardController::class, 'destroyMultiple'])->middleware('admin');    
});
