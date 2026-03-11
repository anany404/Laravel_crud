<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// you can keep the welcome page or redirect to student list
Route::get('/', function () {
    return redirect()->route('students.index');
});

// resourceful routes for students CRUD
Route::resource('students', StudentController::class)->only([
    'index', 'create', 'store', 'edit', 'update', 'destroy'
]);

