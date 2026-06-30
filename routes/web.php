<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [UserController::class, 'index'])->name('frontend.index');
Route::get('/about', [UserController::class, 'about'])->name('frontend.about');
Route::get('/categories', [UserController::class, 'categories'])->name('frontend.categories');
Route::get('/stories', [UserController::class, 'stories'])->name('frontend.stories');


//  Route::view('/admin','backend.admin-dashboard');






Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


 
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin', [AdminController::class, 'AdminDashboard'])->name('backend.admin-dashboard');
    Route::get('/addcategory', [AdminController::class, 'adacategory'])->name('backend.add-category');
    Route::get('/addpost', [AdminController::class, 'addpost'])->name('backend.add-post');
    Route::get('/posts', [AdminController::class, 'posts'])->name('backend.posts');
    Route::get('/category', [AdminController::class, 'category'])->name('backend.category');

});

require __DIR__ . '/auth.php';
