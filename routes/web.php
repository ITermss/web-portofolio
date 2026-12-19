<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/education', [HomeController::class, 'education'])->name('education');
Route::get('/experience', [HomeController::class, 'experience'])->name('experience');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/portfolio', [PortfolioController::class, 'projects'])
    ->name('portfolio.projects');

Route::get('/portfolio/{project:slug}', [PortfolioController::class, 'show'])
    ->name('portfolio.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/dashboard/cache/clear', [DashboardController::class, 'clearCache'])
        ->name('dashboard.cache.clear');

    Route::prefix('post')->name('post.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/dashboard/cache/clear', [DashboardController::class, 'clearCache'])
            ->name('dashboard.cache.clear');

        Route::get('/contacts', [ContactAdminController::class, 'index'])
            ->name('contacts.index');

        Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
            ->name('contacts.show');

        Route::get('/projects', [ProjectController::class, 'index'])
            ->name('projects.index');
    });

    Route::get('/contacts', [ContactAdminController::class, 'index'])
        ->name('contacts.index');

    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
        ->name('contacts.show');

    Route::get('/projects/trash', [ProjectController::class, 'trash'])
        ->name('projects.trash');

    Route::patch('/projects/{project}/restore', [ProjectController::class, 'restore'])
        ->name('projects.restore');

    Route::delete('/projects/{project}/force-delete', [ProjectController::class, 'forceDelete'])
        ->name('projects.forceDelete');

    Route::patch('/projects/{project}/publish', [ProjectController::class, 'publish'])
        ->name('projects.publish');

    Route::put('/projects/{project}/images/{image}/caption', [ProjectController::class, 'updateImageCaption'])
        ->name('projects.images.caption');

    Route::delete('/projects/{project}/images/{image}', [ProjectController::class, 'deleteImage'])
        ->name('projects.images.destroy');

    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('skills', SkillController::class)->only(['store', 'update', 'destroy']);
    Route::resource('educations', EducationController::class)->only(['store', 'update', 'destroy']);
    Route::resource('experiences', ExperienceController::class)->only(['store', 'update', 'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/projects/{slug}', [ProjectController::class, 'publicShow'])
    ->name('projects.public-show');

require __DIR__.'/auth.php';
