<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;



use App\Models\Blog;
use App\Models\Category;

Route::get('/', function () {
    $featuredBlogs = Blog::latest()->take(3)->get();
    $categories = Category::withCount('blogs')->latest()->take(4)->get();
    return view('home', compact('featuredBlogs', 'categories'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/blogs',[BlogController::class,'index'])->name('blogs');

Route::get('/blog/{slug}',[BlogController::class,'show'])->name('blogs.show');

Route::get('/blogs/category/{category:slug}', [BlogController::class, 'blogsByCategory'])->name('blogs.category');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');



Route::prefix('admin')->middleware(['auth','admin','verified'])->group(function () {
    Route::get('/post', [UserController::class, 'post'])->name('admin.post');
    Route::get('/dashboard',[UserController::class,'index'])->name('admin.dashboard');
    Route::get('/create',[UserController::class,'create'])->name('admin.create');
    Route::post('/store',[BlogController::class,'store'])->name('admin.store');
    Route::get('/posts', [BlogController::class, 'adminIndex'])->name('admin.posts.index');
    Route::get('/posts/{blog}/edit', [BlogController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/posts/{blog}', [BlogController::class, 'update'])->name('admin.posts.update');
    Route::delete('/posts/{blog}', [BlogController::class, 'destroy'])->name('admin.posts.destroy');
    Route::resource('/categories', \App\Http\Controllers\Admin\CategoryController::class)->names('admin.categories');
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');

    Route::post('/upload-image', [BlogController::class, 'uploadImage'])->name('admin.uploadImage');

});
Route::get('/dashboard',[UserController::class,'profile'])->middleware(['auth','verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::post('/subscribe', [\App\Http\Controllers\SubscriptionController::class, 'store'])->name('subscribe');
