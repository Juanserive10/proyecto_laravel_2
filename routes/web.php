<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\CourseController;


Route::get('/', function () {
    return view('welcome');
});

//Rutas para Instructor
Route::get("/instructors", [InstructorController::class, "index"])->name("instructors.index");
Route::post("/instructors", [InstructorController::class, "store"])->name("instructors.store");
Route::get("/instructors/{id}", [InstructorController::class, "edit"])->name("instructors.edit");
Route::put("/instructors/{id}", [InstructorController::class, "update"])->name("instructors.update");
Route::delete("/instructors/{id}", [InstructorController::class, "destroy"])->name("instructors.destroy");

//Rutas para Course
Route::get("/courses", [CourseController::class, "index"])->name("courses.index");
Route::post("/courses", [CourseController::class, "store"])->name("courses.store");
Route::get("/courses/{id}", [CourseController::class, "edit"])->name("courses.edit");
Route::put("/courses/{id}", [CourseController::class, "update"])->name("courses.update");
Route::delete("/courses/{id}", [CourseController::class, "destroy"])->name("courses.destroy");
