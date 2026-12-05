<?php

use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DiscussionController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\NewsController;
use Illuminate\Support\Facades\Route;

// Public Authentication Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public Read Routes
Route::get('/modules', [ModuleController::class, 'index']);
Route::get('/modules/category/{category}', [ModuleController::class, 'byCategory']);
Route::get('/modules/{module}', [ModuleController::class, 'show'])->whereNumber('module');

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{news}', [NewsController::class, 'show'])->whereNumber('news');

Route::get('/discussions', [DiscussionController::class, 'index']);
Route::get('/discussions/{discussion}', [DiscussionController::class, 'show'])->whereNumber('discussion');
Route::post('/discussions', [DiscussionController::class, 'store']);

// Public AI Routes
Route::post('/analyze-image', [AiController::class, 'analyzeImage']);
Route::get('/generate-quiz', [AiController::class, 'generateQuiz']);

// Protected Token-Authenticated Routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-profile', [AuthController::class, 'updateProfile']);
    Route::post('/update-password', [AuthController::class, 'updatePassword']);

    // Modules CRUD + Upload
    Route::post('/modules', [ModuleController::class, 'store']);
    Route::match(['put', 'patch', 'post'], '/modules/{module}', [ModuleController::class, 'update'])->whereNumber('module');
    Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->whereNumber('module');

    // News CRUD + Upload
    Route::post('/news', [NewsController::class, 'store']);
    Route::match(['put', 'patch', 'post'], '/news/{news}', [NewsController::class, 'update'])->whereNumber('news');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->whereNumber('news');

    // Discussions Admin Management (Reply/Edit/Delete)
    Route::match(['put', 'patch'], '/discussions/{discussion}', [DiscussionController::class, 'update'])->whereNumber('discussion');
    Route::delete('/discussions/{discussion}', [DiscussionController::class, 'destroy'])->whereNumber('discussion');
});
