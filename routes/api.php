<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum', 'blocked'])->group(function () {
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
});
