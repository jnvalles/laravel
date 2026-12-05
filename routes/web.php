<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\CheckAdmissionPeriod;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ApplicationReviewController;

// ---------------- Public pages ----------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// the "Apply Now" button on the home page
Route::redirect('/apply', '/applicant/application/create')->name('apply');

// ---------------- Guest only ----------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store')
        ->middleware('throttle:5,1');            // max 5 login attempts per minute
});

// ---------------- Any logged-in user ----------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
});

// ---------------- Applicant area ----------------
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', ApplicantDashboardController::class)->name('dashboard');

    // a new application can only be started while the admission period is open
    Route::middleware(CheckAdmissionPeriod::class)->group(function () {
        Route::get('/application/create', [ApplicationController::class, 'create'])->name('application.create');
        Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');
    });

    Route::post('/application/{application}/submit', [ApplicationController::class, 'submit'])->name('application.submit');

    // requirements page: GET shows the page, POST uploads one file
    Route::get('/application/{application}/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/application/{application}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});

// ---------------- Admin area ----------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('programs', ProgramController::class);

    Route::get('/applications', [ApplicationReviewController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationReviewController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}/status', [ApplicationReviewController::class, 'updateStatus'])->name('applications.status');
});

// ---------------- Fallback 404 ----------------
Route::fallback(function () {
    abort(404);
});
