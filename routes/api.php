<?php

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\Admin\{
    MenuController,
    NewsController,
    NoticeController,
    EventController,
    GalleryController,
    DownloadController,
    ThemeController, 
    CourseController, 
    CarouselController, 
    AboutSchoolController,
    ExecutiveTeamController,
    AcademicTeamController,
    SchoolInfoController,
    ContactMessageController,
    PrincipalMessageController
};


use App\Http\Controllers\AuthController;

// Default test route
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working ✅']);
});

Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/user', [AuthController::class, 'user']);
    Route::post('/admin/logout', [AuthController::class, 'logout']);
    Route::post('/admin/change-password', [AuthController::class, 'changePassword']);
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
Route::get('/about', [ContentController::class, 'about']);
Route::get('/executive-teams', [ContentController::class, 'executiveTeams']);
Route::get('/academic-teams', [ContentController::class, 'academicTeams']);
Route::get('/events/{id}', [ContentController::class, 'eventDetail']);
Route::get('/notices/{id}', [ContentController::class, 'noticeDetail']);
Route::get('/news/{id}', [ContentController::class, 'newsDetail']);


Route::post('/contact-message', [ContentController::class, 'contactMessage']);

// ===== Admin (CRUD) APIs =====
Route::prefix('admin')->group(function () {
    Route::apiResource('menus', MenuController::class);
    Route::apiResource('news', NewsController::class);
    Route::apiResource('notices', NoticeController::class);
    Route::apiResource('events', EventController::class);
    Route::apiResource('gallery', GalleryController::class);
    Route::apiResource('downloads', DownloadController::class);
    Route::apiResource('courses', CourseController::class);
    
    Route::apiResource('executive-teams', ExecutiveTeamController::class);
    Route::apiResource('academic-teams', AcademicTeamController::class);
    Route::apiResource('carousel-items', CarouselController::class);
    
    Route::get('theme', [ThemeController::class, 'index']);
    Route::post('theme', [ThemeController::class, 'update']);

    Route::get("/about-school", [AboutSchoolController::class, "index"]);
    Route::post("/about-school/update", [AboutSchoolController::class, "update"]);

    Route::get('/school-info', [SchoolInfoController::class, 'index']);
    Route::post('/school-info/update', [SchoolInfoController::class, 'update']);

    Route::get('/contact-messages', [ContactMessageController::class, 'index']);
    Route::get('/contact-messages/{id}', [ContactMessageController::class, 'show']);
    Route::post('/contact-messages/{id}/status', [ContactMessageController::class, 'updateStatus']);
    Route::delete('/contact-messages/{id}', [ContactMessageController::class, 'destroy']);

    Route::get('/principal-message', [PrincipalMessageController::class, 'showData']);
    Route::post('/principal-message/save', [PrincipalMessageController::class, 'saveData']);
});
