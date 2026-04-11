<?php

use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\EventRegistrationController;
use App\Http\Controllers\Api\EventsController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Student Pannel Auth API'S
Route::post('/register',[StudentAuthController::class,'register']);
Route::post('/login',[StudentAuthController::class,'login']);
Route::post('/logout',[StudentAuthController::class,'logout'])->middleware('auth:sanctum');

// Secured Event Registration API'S
Route::middleware('auth:sanctum')->post('event/register',[EventRegistrationController::class,'store']);
// Unsecured api
// Route::get('event/my-registrations/{id}',[EventRegistrationController::class,'MyRegistrations']);

// Secured api  for Myregistrations
Route::middleware('auth:sanctum')->get('event/my-registrations',[EventRegistrationController::class,'MyRegistrations']);

// Certificate API'S
// testing api for certificate 
Route::get('/test-certificate/{id}', [CertificateController::class, 'testCertificate']);

// secured api for certificate
Route::middleware('auth:sanctum')->get('certificates/myCertificates',[CertificateController::class,'myCertificates']);
Route::middleware('auth:sanctum')->get('certificates/preview-certificate/{id}',[CertificateController::class,'previewCertificate']);
Route::middleware('auth:sanctum')->get('certificates/download-certificate/{id}',[CertificateController::class,'downloadCertificate']);

// Delete or cancel registration API (secured)
Route::delete('event/cancel-registration/{id}',[EventRegistrationController::class,'destroy'])->middleware('auth:sanctum');

// Evens API'S
Route::get('/events',[EventsController::class,'getAllEvents']);
Route::get('/events-latest',[EventsController::class, 'latest']);
Route::get('/events-featured',[EventsController::class, 'featured']);
Route::get('/events-trending',[EventsController::class, 'trending']);
Route::get('/event/{slug}',[EventsController::class,'show']);


