<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return 'API';
});

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/projects', [ProjectController::class, 'index']);
//     Route::post('/projects', [ProjectController::class, 'store']);
//     Route::get('/projects/{id}', [ProjectController::class, 'show']);
// });

Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);

