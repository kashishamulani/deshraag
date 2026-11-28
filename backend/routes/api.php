<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\ProjectController as PublicProjectController;
use App\Http\Controllers\Api\EventController as PublicEventController;
use App\Http\Controllers\Api\BlogController as PublicBlogController;
use App\Http\Controllers\Api\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/donations', [DonationController::class, 'store']);


Route::post('/donations/razorpay/order',  [DonationController::class, 'createRazorpayOrder']);
Route::post('/donations/razorpay/verify', [DonationController::class, 'verifyRazorpayPayment']);


Route::get('/projects', [PublicProjectController::class, 'index']);
Route::get('/projects/{project}', [PublicProjectController::class, 'show']);

Route::get('/events', [PublicEventController::class, 'index']);
Route::get('/events/{event}', [PublicEventController::class, 'show']);

Route::get('/blogs', [PublicBlogController::class, 'index']);
Route::get('/blogs/{blog}', [PublicBlogController::class, 'show']);

Route::get('/albums', [GalleryController::class, 'albums']);
Route::get('/albums/{album}', [GalleryController::class, 'album']);
Route::get('/videos', [GalleryController::class, 'videos']);