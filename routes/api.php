<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Middleware\RoleMiddleware;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', fn(Request $request) => $request->user());
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserController::class, 'index']); // list semua user
    Route::get('/users/{id}', [UserController::class, 'show']); // detail user
    Route::post('/users', [UserController::class, 'store']); // tambah user
    Route::put('/users/{id}', [UserController::class, 'update']); // update user
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // hapus user
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'show']);
    Route::put('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'update']);
});

Route::middleware('auth:sanctum')->group(function () {

    // Category
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store'])->middleware(RoleMiddleware::class . ':admin');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->middleware(RoleMiddleware::class . ':admin');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->middleware(RoleMiddleware::class . ':admin');

    // Album
    Route::get('/albums', [AlbumController::class, 'index']);
    Route::post('/albums', [AlbumController::class, 'store'])->middleware(RoleMiddleware::class . ':admin,guru');
    Route::put('/albums/{id}', [AlbumController::class, 'update'])->middleware(RoleMiddleware::class . ':admin,guru');
    Route::delete('/albums/{id}', [AlbumController::class, 'destroy'])->middleware(RoleMiddleware::class . ':admin');

    // Media
    Route::get('/media', [MediaController::class, 'index']);
    Route::get('/media/{id}', [MediaController::class, 'show']);
    Route::post('/media', [MediaController::class, 'store'])->middleware(RoleMiddleware::class . ':guru,admin');
    Route::put('/media/{id}/approve', [MediaController::class, 'approve'])->middleware(RoleMiddleware::class . ':admin');
    Route::put('/media/{id}', [MediaController::class, 'update'])->middleware(RoleMiddleware::class . ':admin,guru');
    Route::delete('/media/{id}', [MediaController::class, 'destroy'])->middleware(RoleMiddleware::class . ':admin,guru');

    Route::get('/news', [NewsController::class, 'index']);
    Route::get('/news/{slug}', [NewsController::class, 'show']);
    Route::post('/news', [NewsController::class, 'store'])->middleware(RoleMiddleware::class . ':admin');
    Route::put('/news/{news}', [NewsController::class, 'update'])->middleware(RoleMiddleware::class . ':admin');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->middleware(RoleMiddleware::class . ':admin');

    // Like & Comment
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/media/{id}/like', [LikeController::class, 'toggle']);

        // comments paginated
        Route::get('/media/{id}/comments', [CommentController::class, 'index']);
        Route::post('/media/{id}/comments', [CommentController::class, 'store']);
        Route::put('/comments/{id}', [CommentController::class, 'update']);
        Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

    });
});
