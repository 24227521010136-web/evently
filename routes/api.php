<?php

use App\Http\Controllers\Api\EventRegistrationController;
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
Route::post('/logout',[StudentAuthController::class,'logout'])->middleware('auth:sanctum');

// Event Registration API'S
Route::post('event/register',[EventRegistrationController::class,'store']);
// Unsecured api
// Route::get('event/my-registrations/{id}',[EventRegistrationController::class,'MyRegistrations']);

// Secured api 
Route::middleware('auth:sanctum')->get('event/my-registrations',[EventRegistrationController::class,'MyRegistrations']);
Route::delete('event/cancel-registration/{id}',[EventRegistrationController::class,'destroy'])->middleware('auth:sanctum');

// Evens API'S
Route::get('/events',[EventsController::class,'getAllEvents']);
Route::get('/events-latest',[EventsController::class, 'latest']);
Route::get('/events-featured',[EventsController::class, 'featured']);
Route::get('/events-trending',[EventsController::class, 'trending']);
Route::get('/event/{slug}',[EventsController::class,'show']);


