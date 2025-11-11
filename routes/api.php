<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\Admin\{
    MenuController,
    NewsController,
    NoticeController,
    EventController,
    GalleryController,
    DownloadController,
    ThemeController, CourseController
};


use App\Http\Controllers\AuthController;

// Default test route
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working ✅']);
});

Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


// ===== Public (frontend) APIs =====
Route::get('/theme', [ContentController::class, 'theme']);
Route::get('/courses', [ContentController::class, 'courses']);
Route::get('/menus', [ContentController::class, 'menus']);
Route::get('/carousel', [ContentController::class, 'carousel']);
Route::get('/news', [ContentController::class, 'news']);
Route::get('/notices', [ContentController::class, 'notices']);
Route::get('/popup-notices', [ContentController::class, 'popup_notices']);
Route::get('/events', [ContentController::class, 'events']);
Route::get('/principal-message', [ContentController::class, 'principalMessage']);
Route::get('/downloads', [ContentController::class, 'downloads']);
Route::get('/gallery', [ContentController::class, 'gallery']);
Route::get('/school-info', [ContentController::class, 'school_info']);

// ===== Admin (CRUD) APIs =====
Route::prefix('admin')->group(function () {
    Route::apiResource('menus', MenuController::class);
    Route::apiResource('news', NewsController::class);
    Route::apiResource('notices', NoticeController::class);
    Route::apiResource('events', EventController::class);
    Route::apiResource('gallery', GalleryController::class);
    Route::apiResource('downloads', DownloadController::class);
    Route::get('themes', [ThemeController::class, 'index']);
    Route::patch('themes', [ThemeController::class, 'update']);
});
