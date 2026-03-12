<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserTempController;
use App\Http\Controllers\Api\PostedGigTempController;
use App\Http\Controllers\Api\GigApplicationTempController;
use App\Http\Controllers\Api\WorkerPositionController;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Api\UserLocationController;
use App\Http\Controllers\Api\GigMessageController;
use App\Http\Controllers\Api\GigWorkerFavoriteController;

// Users
Route::post('/login', [UserTempController::class, 'login']);
Route::post('/register', [UserTempController::class, 'register']);
Route::get('/user/{id}', [UserTempController::class, 'getUser']);
Route::get('/users', [UserTempController::class, 'index']);
Route::get('user/{userId}/gig-history', [UserTempController::class, 'gigHistory']);
Route::get('/profile/{id}', [UserTempController::class, 'profile']);
Route::post('/profile/update/{id}', [UserTempController::class, 'update']);

// Gigs
Route::post('/gig', [PostedGigTempController::class, 'store']);
Route::get('/gigs', [PostedGigTempController::class, 'index']);
Route::get('/gig/{id}', [PostedGigTempController::class, 'show']);

// Applications
Route::post('/applications', [GigApplicationTempController::class, 'store']);
Route::get('/applications', [GigApplicationTempController::class, 'index']);
Route::put('/applications/{id}/accept', [GigApplicationTempController::class, 'accept']);
Route::patch('applications/{id}/progress', [GigApplicationTempController::class, 'updateProgress']);
Route::put('/application/{id}/progress', [GigApplicationTempController::class, 'updateProgress']);
Route::get('/worker/current-gig/{userId}', [GigApplicationTempController::class, 'myCurrentGig']);
Route::get('users/{userId}/gig-history', [UserTempController::class, 'gigHistory']);
Route::get('users/{id}/host-history', [UserTempController::class, 'hostGigHistory']);
Route::get('/worker-positions', [WorkerPositionController::class, 'index']);


Route::post('/user-location', [UserLocationController::class, 'update']); // update current location
Route::get('/user-location/{userId}', [UserLocationController::class, 'get']); // get single user location
Route::get('/user-locations', [UserLocationController::class, 'index']); // get all locations


Route::get('/gig-messages/{gigId}', [GigMessageController::class, 'index']);
Route::post('/gig-messages', [GigMessageController::class, 'store']);

Route::post('/gig-worker-favorite', [GigWorkerFavoriteController::class, 'store']);
Route::delete('/gig-worker-favorite', [GigWorkerFavoriteController::class, 'destroy']);
Route::get('/gig-worker-favorites/{hostId}', [GigWorkerFavoriteController::class, 'index']);

// Add skill to user profile (verified = 0)
Route::post('/users/{id}/add-skill', [UserTempController::class, 'addSkill']);

Route::get('/profile_pictures/{filename}', function ($filename) {
    $path = storage_path("app/public/profile_pictures/$filename");

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Access-Control-Allow-Origin' => '*',   // <-- CORS header for Flutter Web
    ]);
});

Route::get('/test', function () {
    return response()->json([
        'message' => 'Gig App API is working'
    ]);
});