<?php

use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/module', [PageController::class, 'modules'])->name('modules.index');
Route::get('/module/{id}', [PageController::class, 'moduleDetail'])->whereNumber('id')->name('modules.show');
Route::get('/news', [PageController::class, 'news'])->name('news.index');
Route::get('/news/{id}', [PageController::class, 'newsDetail'])->whereNumber('id')->name('news.show');
Route::get('/quiz', [PageController::class, 'quiz'])->name('quiz');
Route::get('/forum', [PageController::class, 'forum'])->name('forum');
Route::get('/lens-ai', [PageController::class, 'lensAi'])->name('lens-ai');
Route::get('/auth', [PageController::class, 'auth'])->name('auth');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/konten', [PageController::class, 'adminContent'])->name('content');
    Route::get('/profile', [PageController::class, 'adminProfile'])->name('profile');
});

// Serve public storage files reliably even when OS symlink is unavailable
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    abort_unless(Storage::disk('public')->exists($cleanPath), 404);

    return Storage::disk('public')->response($cleanPath);
})->where('path', '.*');
