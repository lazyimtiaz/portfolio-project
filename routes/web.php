<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Models\User;





Route::prefix('{url_name}')->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/services', [HomeController::class, 'service'])->name('services');

    // Contact submission
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

    // Projects
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/project/{id}/{slug}', [ProjectController::class, 'project'])->name('project');

    // Blogs
    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
    Route::get('/blog/{id}/{slug}', [BlogController::class, 'blog'])->name('blog');

});