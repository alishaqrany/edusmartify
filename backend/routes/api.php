<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\ParentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\UserController;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
|
| All routes here are prefixed with /api/v1
| Module routes will be loaded automatically by nwidart/laravel-modules
|
*/

// ─────────────────────────────────────────────────
// Public Routes
// ─────────────────────────────────────────────────

// Health check
Route::get('/health', function () {
    return ApiResponse::success([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => '1.0.0',
        'laravel' => app()->version(),
    ], 'EduSmartify API is running');
})->name('api.health');

// Root
Route::get('/', function () {
    return ApiResponse::success([
        'name' => 'EduSmartify API',
        'version' => 'v1',
        'documentation' => url('/docs/api'),
    ]);
})->name('api.root');

// ─────────────────────────────────────────────────
// Auth Routes (Guest)
// ─────────────────────────────────────────────────
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
});

// ─────────────────────────────────────────────────
// Authenticated Routes
// ─────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthController::class, 'me'])->name('me');
    });

    // Profile (self-service)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'changePassword'])->name('password');
        Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('avatar');
    });

    // Users Management (admin)
    Route::middleware(['permission:users.view'])->group(function () {
        Route::apiResource('users', UserController::class);
    });

    // Parent Routes
    Route::prefix('parents')->name('parents.')->middleware(['role:parent'])->group(function () {
        Route::get('/children', [ParentController::class, 'children'])->name('children');
        Route::post('/link', [ParentController::class, 'link'])->name('link');
        Route::delete('/children/{studentId}', [ParentController::class, 'unlink'])->name('unlink');
    });
});
