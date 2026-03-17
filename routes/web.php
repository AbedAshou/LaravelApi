<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\StundetController;
use App\Http\Controllers\Training_coursesController;

// start courses
Route::get('/', [Homecontroller::class , 'index'])->name('home');
Route::get('/courses' , [CoursesController::class , 'index'])->name('courses.index');
Route::get('/create_courses',[CoursesController::class , 'create'])->name('courses.create');
Route::POST('/store_courses',[CoursesController::class , 'store'])->name('courses.store');
Route::get('/destroy_courses/{id}',[CoursesController::class , 'destroy'])->name('courses.destroy');
Route::get('/edit_courses/{id}',[CoursesController::class , 'edit'])->name('courses.edit');
Route::put('/update_courses/{id}',[CoursesController::class , 'update'])->name('courses.update');
// start students
Route::get('/students' , [StundetController::class , 'index'])->name('students.index');
Route::get('/create_students',[StundetController::class , 'create'])->name('students.create');
Route::POST('/store_students',[StundetController::class , 'store'])->name('students.store');
Route::get('/destroy_students/{id}',[StundetController::class , 'destroy'])->name('students.destroy');
Route::get('/edit_students/{id}',[StundetController::class , 'edit'])->name('students.edit');
Route::put('/update_students/{id}',[StundetController::class , 'update'])->name('students.update');
// start training_courses
Route::get('/training_courses' , [Training_coursesController::class , 'index'])->name('training_courses.index');
Route::get('/create_training_courses',[Training_coursesController::class , 'create'])->name('training_courses.create');
Route::POST('/store_training_courses',[Training_coursesController::class , 'store'])->name('training_coursess.store');
Route::get('/destroy_training_courses/{id}',[Training_coursesController::class , 'destroy'])->name('training_courses.destroy');
Route::get('/edit_training_courses/{id}',[Training_coursesController::class , 'edit'])->name('training_courses.edit');
Route::put('/update_training_courses/{id}',[Training_coursesController::class , 'update'])->name('training_courses.update');
Route::put('/details_training_courses/{id}',[Training_coursesController::class , 'details'])->name('training_courses.details');


//test
Route::get('/hi' , function(){
   
})->middleware('PoliceMan');