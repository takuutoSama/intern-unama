<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TournamentController::class, 'index'])->name('home');
Route::post('/daftar-tim', [TournamentController::class, 'registerTeam'])->name('tournaments.register');

// Unified Login & Registration Portal
Route::get('/login', [AuthController::class, 'showPortal'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showPortal'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Category-Specific & Admin Dashboards
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/ml', [DashboardController::class, 'mlDashboard'])->name('dashboard.ml');
    Route::get('/dashboard/futsal', [DashboardController::class, 'futsalDashboard'])->name('dashboard.futsal');
    Route::post('/dashboard/{category}/teams', [DashboardController::class, 'storeTeam'])->name('dashboard.teams.store');
    Route::post('/dashboard/teams/{team}/payment', [DashboardController::class, 'uploadPayment'])->name('dashboard.teams.payment');

    Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
    Route::patch('/dashboard/admin/teams/{team}', [DashboardController::class, 'updateTeamStatus'])->name('dashboard.admin.teams.status');
    Route::delete('/dashboard/admin/teams/{team}', [DashboardController::class, 'destroyTeam'])->name('dashboard.admin.teams.destroy');
});
