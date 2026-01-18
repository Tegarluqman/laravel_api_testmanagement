<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectStatusController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED (JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // Auth
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Project Status (read-only)
    Route::get('/project-statuses', [ProjectStatusController::class, 'index']);

    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Tasks (global)
    Route::apiResource('projects.tasks',TaskController::class)->shallow();

    // Test auth
    Route::get('/test-auth', function () {
        return response()->json([
            'status' => 'authenticated',
            'user' => auth('api')->user(),
        ]);
    });
});
