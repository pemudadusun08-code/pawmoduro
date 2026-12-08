<?php

use App\Http\Controllers\TumbuhController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TumbuhController::class, 'index']);
Route::get('/state', [TumbuhController::class, 'state']);
Route::post('/welcome', [TumbuhController::class, 'welcome']);
Route::post('/pet', [TumbuhController::class, 'pet']);
Route::post('/tasks', [TumbuhController::class, 'store']);
Route::patch('/tasks/{id}/done', [TumbuhController::class, 'done']);
Route::delete('/tasks/{id}', [TumbuhController::class, 'destroy']);
Route::post('/ai/tasks', [TumbuhController::class, 'generate'])->middleware('throttle:10,1');
