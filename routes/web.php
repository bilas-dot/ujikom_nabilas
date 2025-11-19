<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GuruController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [WebAuthController::class, 'register'])->name('register.post');

Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile'); // tampilkan halaman profile
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update'); // proses update
});


Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
Route::get('/news/{news}/views', function (App\Models\News $news) {
    return response()->json(['views' => $news->views]);
});

Route::get('/about', [AboutController::class, 'about'])->name('about-us.index');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/gallery/{album}/media', [GalleryController::class, 'media'])->name('gallery.media');

Route::get('/media/{media}/comments', [CommentController::class, 'index'])->name('media.comments');

Route::middleware('auth')->group(function () {
    Route::post('/media/{media}/like', [LikeController::class, 'toggle'])->name('media.like');
    Route::get('/media/{media}/likes-preview', [LikeController::class, 'preview'])
    ->name('media.likes.preview');
    Route::post('/media/{media}/comments', [CommentController::class, 'store'])->name('media.comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});


Route::middleware(['auth', RoleMiddleware::class . ':guru'])->prefix('guru')->group(function () {
    Route::get('/upload', [GuruController::class, 'uploadForm'])->name('guru.upload.form');
    Route::post('/upload', [GuruController::class, 'uploadStore'])->name('guru.upload.store');
    Route::delete('/guru/media/{id}', [GuruController::class, 'deleteMedia'])->name('guru.media.delete')->middleware('auth');

});
