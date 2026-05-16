<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home / Welcome page
Route::get('/', function () {
    return view('index'); // loads resources/views/home.blade.php
});

/* ----------------------
   Registration
---------------------- */
Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class, 'store']);

/* ----------------------
   Login / Logout
---------------------- */
Route::get('/login', [LoginController::class, 'show']);
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);

/* ----------------------
   Dashboard (Protected)
---------------------- */
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('checklogin');

/* ----------------------
   Jobs (Employer Only)
---------------------- */
// Show post job form
Route::get('/jobs/create', [JobController::class, 'create'])
    ->middleware('checklogin');

// Store job in database
Route::post('/jobs', [JobController::class, 'store'])
    ->middleware('checklogin');

/* ----------------------
   Jobs (Job Seeker will use these later)
---------------------- */
// Example route to view jobs (for job seekers)
Route::get('/jobs', [JobController::class, 'index'])
    ->middleware('checklogin');

    // Show apply form
Route::get('/jobs/apply/{id}', [JobController::class, 'applyForm'])
    ->middleware('checklogin');

// Submit application
Route::post('/jobs/apply/{id}', [JobController::class, 'apply'])
    ->middleware('checklogin');

    // Job Seeker: view applied jobs
Route::get('/applied-jobs', [JobController::class, 'appliedJobs'])
    ->middleware('checklogin');

    // Contact Page
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'send']);

/* ----------------------
   Admin Panel
---------------------- */
Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'login']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/user/delete/{id}', [AdminController::class, 'deleteUser']);
Route::get('/admin/job/delete/{id}', [AdminController::class, 'deleteJob']);

Route::get('/admin/logout', [AdminController::class, 'logout']);



