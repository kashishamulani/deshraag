<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectPhotoController;
use App\Http\Controllers\Admin\PhotoGalleryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\VideoGalleryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CampaignController;

Route::redirect('/', '/admin/login');

Route::prefix('admin')->group(function () {

    // Guest only
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

    // Protected
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        // JSON API routes (/admin/api/...), defined in routes/admin_api.php
        Route::prefix('api')->name('admin.api.')->group(base_path('routes/admin_api.php'));

        // vacancy: pages only (data comes from the API)
        Route::get('/vacancy', [VacancyController::class, 'index'])->name('admin.vacancy.index');
        Route::get('/vacancy/create', [VacancyController::class, 'create'])->name('admin.vacancy.create');
        Route::get('/vacancy/{vacancy}/edit', [VacancyController::class, 'edit'])->name('admin.vacancy.edit');
         Route::post('/upload-image', [VacancyController::class, 'uploadImage'])->name('admin.upload.image');

        // project
        Route::get('/project', [ProjectController::class, 'index'])->name('admin.project.index');
        Route::get('/project/create', [ProjectController::class, 'create'])->name('admin.project.create');
        Route::get('/project/{project}/edit', [ProjectController::class, 'edit'])->name('admin.project.edit');


        // photogallery: pages only (data comes from the API)
        Route::get('/photogallery', [PhotoGalleryController::class, 'index'])->name('admin.photogallery.index');
        Route::get('/photogallery/create', [PhotoGalleryController::class, 'create'])->name('admin.photogallery.create');
        Route::get('/photogallery/{album}', [PhotoGalleryController::class, 'show'])->name('admin.photogallery.show');
        Route::get('/photogallery/{album}/edit', [PhotoGalleryController::class, 'edit'])->name('admin.photogallery.edit');


                Route::get('/project/photos', [ProjectPhotoController::class, 'index'])->name('admin.project.photos');
        Route::get('/project/{project}/photos', [ProjectPhotoController::class, 'show'])->name('admin.project.photos.show');

     
        // blog: pages only (data comes from the API)
        Route::get('/blog', [BlogController::class, 'index'])->name('admin.blog.index');
        Route::get('/blog/create', [BlogController::class, 'create'])->name('admin.blog.create');
        Route::get('/blog/{blog}/edit', [BlogController::class, 'edit'])->name('admin.blog.edit');

   
        // video gallery: pages only (data comes from the API)
        Route::get('/videogallery', [VideoGalleryController::class, 'index'])->name('admin.videogallery.index');
        Route::get('/videogallery/create', [VideoGalleryController::class, 'create'])->name('admin.videogallery.create');
        Route::get('/videogallery/{video}/edit', [VideoGalleryController::class, 'edit'])->name('admin.videogallery.edit');

        
        // events: pages only (data comes from the API)
        Route::get('/events', [EventController::class, 'index'])->name('admin.events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('admin.events.create');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
        // campaign: pages only (data comes from the API)
        Route::get('/campaign', [CampaignController::class, 'index'])->name('admin.campaign.index');
        Route::get('/campaign/create', [CampaignController::class, 'create'])->name('admin.campaign.create');
        Route::get('/campaign/{campaign}/edit', [CampaignController::class, 'edit'])->name('admin.campaign.edit');
    });
});