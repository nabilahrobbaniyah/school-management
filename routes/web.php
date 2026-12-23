<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'dashboard'])->name('dashboard');
Route::resource('students', StudentController::class);
