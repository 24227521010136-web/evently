<?php

use App\Http\Controllers\StudentAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Student Pannel API'S
Route::post('/register',[StudentAuthController::class,'register']);
Route::post('/login',[StudentAuthController::class,'login']);
Route::post('/logout',[StudentAuthController::class,'logout'])->middleware('auth:sanctum');;
