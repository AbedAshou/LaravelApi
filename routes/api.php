<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\courseController;
use App\Http\Controllers\Api\studentcontroller;
use App\Http\Controllers\Api\AuthapiController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/courses' , [courseController::class , 'index']);
Route::POST('/store_courses/{id}',[courseController::class , 'store']);
Route::POST('/update_courses/{id}',[courseController::class , 'update']);
Route::get('/destroy_courses/{id}',[courseController::class , 'destroy']);

//// students

Route::apiResource('students' ,studentcontroller::class);

///auth
Route::post('/register' , [AuthapiController::class , 'register']);
Route::post('/login' , [AuthapiController::class , 'login']);
Route::post('/logout' , [AuthapiController::class , 'logout'])->middleware('auth:sanctum');

/// add new
Route::middleware('auth:sanctum')->group(function () {
    
});