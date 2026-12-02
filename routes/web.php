<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/about-us', [PortalController::class, 'aboutUs'])->name('about');
Route::get('/calculator', [PortalController::class, 'calculator'])->name('calculator');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/job-application', [PortalController::class, 'applicationForm'])->name('application.form');
Route::post('/job-application', [PortalController::class, 'saveApplication'])->name('application.save');
Route::get('/my-applications', [PortalController::class, 'viewApplications'])->name('applications.view');
Route::patch('/my-applications/{id}/status', [PortalController::class, 'updateApplicationStatus'])->name('application.status');
Route::delete('/my-applications/{id}', [PortalController::class, 'deleteApplication'])->name('application.delete');

// HR Manager Position & Vacancy Management
Route::post('/company-positions', [PortalController::class, 'storePosition'])->name('positions.store');
Route::patch('/company-positions/{id}', [PortalController::class, 'updatePosition'])->name('positions.update');
Route::delete('/company-positions/{id}', [PortalController::class, 'deletePosition'])->name('positions.delete');