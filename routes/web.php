<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Faculty dashboard
    Route::get('/faculty-dashboard', function () {
        return view('dashboard.faculty');
    })->name('faculty.dashboard');

    // Student dashboard
    Route::get('/student-dashboard', function () {
        return view('dashboard.student');
    })->name('student.dashboard');

    // Registrar dashboard
    Route::get('/registrar-dashboard', function () {
        return view('dashboard.registrar');
    })->name('registrar.dashboard');

    // Enrollment Process
    Route::get('/enrollment-process', function () {
        return view('components.pages-registrar.enrollment process.view');
    })->name('enrollment.process');
});
