<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\courseController;
use App\Http\Controllers\Api\studentcontroller;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v2')->group(function(){

    Route::get('/courses' , [courseController::class , 'index']);
    Route::POST('/store_courses/{id}',[courseController::class , 'store']);
    Route::POST('/update_courses/{id}',[courseController::class , 'update']);
    Route::get('/destroy_courses/{id}',[courseController::class , 'destroy']);

    //// 

    Route::apiResource('students' ,studentcontroller::class);
});

