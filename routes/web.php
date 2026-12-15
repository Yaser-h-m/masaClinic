<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Dashboard\HomepageController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TreatmentSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->middleware('can:clinic.dashboard.view')->name('dashboard');

    Route::middleware('can:clinic.settings.manage')->group(function () {
        Route::get('dashboard/website', [HomepageController::class, 'edit'])->name('dashboard.website.edit');
        Route::patch('dashboard/website', [HomepageController::class, 'update'])->name('dashboard.website.update');
        Route::get('dashboard/services', [ServiceController::class, 'index'])->name('dashboard.services.index');
        Route::get('dashboard/services/create', [ServiceController::class, 'create'])->name('dashboard.services.create');
        Route::post('dashboard/services', [ServiceController::class, 'store'])->name('dashboard.services.store');
        Route::get('dashboard/services/{service}/edit', [ServiceController::class, 'edit'])->name('dashboard.services.edit');
        Route::patch('dashboard/services/{service}', [ServiceController::class, 'update'])->name('dashboard.services.update');
        Route::delete('dashboard/services/{service}', [ServiceController::class, 'destroy'])->name('dashboard.services.destroy');
        Route::post('dashboard/website/services', [ServiceController::class, 'store'])->name('dashboard.website.services.store');
        Route::patch('dashboard/website/services/{service}', [ServiceController::class, 'update'])->name('dashboard.website.services.update');
        Route::delete('dashboard/website/services/{service}', [ServiceController::class, 'destroy'])->name('dashboard.website.services.destroy');
    });

    Route::middleware('can:clinic.users.manage')->group(function () {
        Route::get('dashboard/users', [UserController::class, 'index'])->name('dashboard.users.index');
        Route::get('dashboard/users/create', [UserController::class, 'create'])->name('dashboard.users.create');
        Route::post('dashboard/users', [UserController::class, 'store'])->name('dashboard.users.store');
        Route::get('dashboard/users/{user}/edit', [UserController::class, 'edit'])->name('dashboard.users.edit');
        Route::patch('dashboard/users/{user}', [UserController::class, 'update'])->name('dashboard.users.update');
        Route::delete('dashboard/users/{user}', [UserController::class, 'destroy'])->name('dashboard.users.destroy');
    });

    Route::middleware('can:clinic.patients.view')->group(function () {
        Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    Route::post('patients', [PatientController::class, 'store'])->middleware('can:clinic.patients.create')->name('patients.store');
    Route::put('patients/{patient}', [PatientController::class, 'update'])->middleware('can:clinic.patients.update')->name('patients.update');
    Route::patch('patients/{patient}', [PatientController::class, 'update'])->middleware('can:clinic.patients.update');

    Route::get('appointments', [AppointmentController::class, 'index'])->middleware('can:clinic.appointments.view')->name('appointments.index');
    Route::post('appointments', [AppointmentController::class, 'store'])->middleware('can:clinic.appointments.create')->name('appointments.store');
    Route::patch('appointments/{appointment}', [AppointmentController::class, 'update'])->middleware('can:clinic.appointments.update')->name('appointments.update');
    Route::post('patients/{patient}/treatment-sessions', [TreatmentSessionController::class, 'store'])->middleware('can:clinic.sessions.create')->name('patients.treatment-sessions.store');
});

require __DIR__.'/settings.php';
