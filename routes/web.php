<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    Route::get('/monitoring', [AdminController::class, 'monitoring'])->name('monitoring');
    Route::get('/consultations', [AdminController::class, 'consultations'])->name('consultations');
});

// Doctor Routes
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/patients', [DoctorController::class, 'patients'])->name('patients');
    Route::get('/patients/{id}', [DoctorController::class, 'patientDetail'])->name('patients.detail');
    Route::get('/consultations', [DoctorController::class, 'consultations'])->name('consultations');
    Route::post('/consultations/{id}/reply', [DoctorController::class, 'replyConsultation'])->name('consultations.reply');
});

// Patient Routes
Route::middleware(['auth', 'patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');
    
    Route::get('/monitoring', [PatientController::class, 'monitoring'])->name('monitoring');
    Route::post('/monitoring', [PatientController::class, 'storeMonitoring'])->name('monitoring.store');
    
    Route::get('/consultations', [PatientController::class, 'consultations'])->name('consultations');
    Route::post('/consultations', [PatientController::class, 'storeConsultation'])->name('consultations.store');
    
    Route::get('/anc-schedule', [PatientController::class, 'ancSchedule'])->name('anc_schedule');
});
