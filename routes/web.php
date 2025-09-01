<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LibraryController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::resource('students',StudentController::class);
//teachers
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');  

Route::get('/teachers/{id}', [TeacherController::class, 'show'])->name('teachers.show');
Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');


//personnel administratif
Route::get('/Admin', [AdminController::class, 'index'])->name('Admin.index');
Route::get('/Admin/create', [AdminController::class, 'create'])->name('Admin.create');
Route::post('/Admin', [AdminController::class, 'store'])->name('Admin.store');  
Route::get('/Admin/{id}', [AdminController::class, 'show'])->name('Admin.show');
Route::get('/Admin/{id}/edit', [AdminController::class, 'edit'])->name('Admin.edit');
Route::put('/Admin/{id}', [AdminController::class, 'update'])->name('Admin.update');
Route::delete('/Admin/{id}', [AdminController::class, 'destroy'])->name('Admin.destroy');

//bibliothéques
Route::get('/library', [LibraryController::class, 'index'])->name('Library.index');
Route::get('/library/create', [LibraryController::class, 'create'])->name('Library.create');
Route::post('/library', [LibraryController::class, 'store'])->name('Library.store');  
Route::get('/library/{id}', [LibraryController::class, 'show'])->name('Library.show');  
Route::get('/library/{id}/edit', [LibraryController::class, 'edit'])->name('Library.edit');
Route::put('/library/{id}', [LibraryController::class, 'update'])->name('Library.update');
Route::delete('/library/{id}', [LibraryController::class, 'destroy'])->name('Library.destroy');