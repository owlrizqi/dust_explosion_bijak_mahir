<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('/');

Route::get('/register-success', function () {
    return view('auth.register-success');
})->name('applications-register');

Route::get('/dashboard-user', [DashboardController::class, 'userDashboard'])
    ->middleware(['auth', 'user'])
    ->name('dashboard-user');

Route::get('/dashboard-admin', [DashboardController::class, 'adminDashboard'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard-admin');

Route::get('/dashboard-super-admin', [DashboardController::class, 'superAdminDashboard'])
    ->middleware(['auth', 'super admin'])
    ->name('dashboard-super-admin');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
});

Route::middleware(['auth', 'all admin'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{id}/approve', [ApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{id}/reject', [ApplicationController::class, 'reject'])->name('applications.reject');

    Route::get('/incidents-by-company', [DashboardController::class, 'getIncidentsByCompany']);
});

require __DIR__.'/auth.php';
