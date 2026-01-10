<?php

use App\Http\Controllers\Api\EventsController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Student Pannel API'S
Route::post('/register',[StudentAuthController::class,'register']);
Route::post('/login',[StudentAuthController::class,'login']);
Route::post('/logout',[StudentAuthController::class,'logout'])->middleware('auth:sanctum');;

// Evens API'S
Route::get('/events',[EventsController::class,'getAllEvents']);
Route::get('/event/{slug}',[EventsController::class,'show']);
Route::get('/events-latest',[EventsController::class, 'latest']);
Route::get('/events-featured',[EventsController::class, 'featured']);
Route::get('/events-trending',[EventsController::class, 'trending']);
