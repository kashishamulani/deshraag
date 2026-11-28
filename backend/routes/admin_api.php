<?php

use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PhotoGalleryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ProjectPhotoController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VideoGalleryController;
use Illuminate\Support\Facades\Route;


Route::get('/vacancy', [VacancyController::class, 'list'])->name('vacancy.list');
Route::post('/vacancy', [VacancyController::class, 'store'])->name('vacancy.store');
Route::get('/vacancy/{vacancy}', [VacancyController::class, 'show'])->name('vacancy.show');
Route::put('/vacancy/{vacancy}', [VacancyController::class, 'update'])->name('vacancy.update');
Route::delete('/vacancy/{vacancy}', [VacancyController::class, 'destroy'])->name('vacancy.destroy');

Route::post('/upload-image', [VacancyController::class, 'uploadImage'])->name('upload.image');


Route::get('/project', [ProjectController::class, 'list'])->name('project.list');
Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
Route::get('/project/{project}', [ProjectController::class, 'show'])->name('project.show');
Route::put('/project/{project}', [ProjectController::class, 'update'])->name('project.update');
Route::delete('/project/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');



Route::get('/photogallery', [PhotoGalleryController::class, 'list'])->name('photogallery.list');
Route::get('/photogallery/albums', [PhotoGalleryController::class, 'albums'])->name('photogallery.albums');
Route::post('/photogallery', [PhotoGalleryController::class, 'store'])->name('photogallery.store');
Route::post('/photogallery/photos', [PhotoGalleryController::class, 'uploadPhotos'])->name('photogallery.photos.upload');
Route::get('/photogallery/{album}', [PhotoGalleryController::class, 'showAlbum'])->name('photogallery.show');
Route::post('/photogallery/{album}/update', [PhotoGalleryController::class, 'update'])->name('photogallery.update');
Route::delete('/photogallery/{album}', [PhotoGalleryController::class, 'destroy'])->name('photogallery.destroy');
Route::post('/photogallery/{album}/photos', [PhotoGalleryController::class, 'storePhotos'])->name('photogallery.photos.store');
Route::delete('/gallery-photo/{photo}', [PhotoGalleryController::class, 'destroyPhoto'])->name('photogallery.photos.destroy');Route::get('/photogallery', [PhotoGalleryController::class, 'list'])->name('photogallery.list');
Route::get('/photogallery/albums', [PhotoGalleryController::class, 'albums'])->name('photogallery.albums');
Route::post('/photogallery', [PhotoGalleryController::class, 'store'])->name('photogallery.store');
Route::post('/photogallery/photos', [PhotoGalleryController::class, 'uploadPhotos'])->name('photogallery.photos.upload');
Route::get('/photogallery/{album}', [PhotoGalleryController::class, 'showAlbum'])->name('photogallery.show');
Route::post('/photogallery/{album}/update', [PhotoGalleryController::class, 'update'])->name('photogallery.update');
Route::delete('/photogallery/{album}', [PhotoGalleryController::class, 'destroy'])->name('photogallery.destroy');
Route::post('/photogallery/{album}/photos', [PhotoGalleryController::class, 'storePhotos'])->name('photogallery.photos.store');
Route::delete('/gallery-photo/{photo}', [PhotoGalleryController::class, 'destroyPhoto'])->name('photogallery.photos.destroy');


Route::get('/project-photos/projects', [ProjectPhotoController::class, 'projects'])->name('project.photos.projects');
Route::post('/project-photos', [ProjectPhotoController::class, 'store'])->name('project.photos.store');



Route::get('/blog', [BlogController::class, 'list'])->name('blog.list');
Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{blog}/update', [BlogController::class, 'update'])->name('blog.update');
Route::delete('/blog/{blog}', [BlogController::class, 'destroy'])->name('blog.destroy');
Route::delete('/blog-image/{image}', [BlogController::class, 'destroyImage'])->name('blog.image.destroy');


Route::get('/campaign', [CampaignController::class, 'list'])->name('campaign.list');
Route::post('/campaign', [CampaignController::class, 'store'])->name('campaign.store');
Route::get('/campaign/{campaign}', [CampaignController::class, 'show'])->name('campaign.show');
Route::post('/campaign/{campaign}/update', [CampaignController::class, 'update'])->name('campaign.update');
Route::delete('/campaign/{campaign}', [CampaignController::class, 'destroy'])->name('campaign.destroy');
Route::delete('/campaign-image/{image}', [CampaignController::class, 'destroyImage'])->name('campaign.image.destroy');


Route::get('/events', [EventController::class, 'list'])->name('events.list');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{event}/update', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
Route::delete('/event-image/{image}', [EventController::class, 'destroyImage'])->name('events.image.destroy');



Route::get('/videogallery', [VideoGalleryController::class, 'list'])->name('videogallery.list');
Route::post('/videogallery', [VideoGalleryController::class, 'store'])->name('videogallery.store');
Route::get('/videogallery/{video}', [VideoGalleryController::class, 'show'])->name('videogallery.show');
Route::put('/videogallery/{video}', [VideoGalleryController::class, 'update'])->name('videogallery.update');
Route::delete('/videogallery/{video}', [VideoGalleryController::class, 'destroy'])->name('videogallery.destroy');


Route::get('/project/{project}/photos', [ProjectController::class, 'photos'])->name('project.photos.index');
Route::delete('/project-photo/{photo}', [ProjectPhotoController::class, 'destroy'])->name('project.photos.destroy');