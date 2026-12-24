<?php

use App\Http\Controllers\Admin\BlogLibraryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/search', [BlogController::class, 'search'])->middleware('throttle:60,1')->name('search');
    Route::get('/feed.xml', [BlogController::class, 'feed'])->name('feed');
    Route::get('/sitemap.xml', [BlogController::class, 'sitemap'])->name('sitemap');
    Route::get('/category/{slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/tag/{slug}', [BlogController::class, 'tag'])->name('tag');
    Route::get('/author/{slug}', [BlogController::class, 'author'])->name('author');
    Route::get('/preview/{post}', [BlogController::class, 'preview'])->middleware('signed')->name('preview');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});
Route::prefix('admin/blog')->name('admin.blog.')->middleware(['auth', 'admin', 'can:manage,App\Models\BlogPost'])->group(function () {
    Route::get('/', [BlogPostController::class, 'dashboard'])->name('dashboard');
    Route::resource('posts', BlogPostController::class)->except('show')->parameters(['posts' => 'post']);
    Route::get('/library/{kind}', [BlogLibraryController::class, 'index'])->name('library');
    Route::post('/library/{kind}', [BlogLibraryController::class, 'save'])->name('library.save');
    Route::delete('/library/{kind}/{id}', [BlogLibraryController::class, 'destroy'])->name('library.destroy');
});
