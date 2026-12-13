<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MappingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SafetyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/register/draft-location', [AuthController::class, 'saveDraftLocation'])->name('register.draft-location');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Admin Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::get('/admin/register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register');
Route::post('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register.submit');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/incident-log', [DashboardController::class, 'incidentLog'])->name('admin.incident-log');
    Route::post('/admin/incident-log/{id}/update-status', [DashboardController::class, 'updateIncidentStatus'])->name('admin.incident.update-status');
    Route::post('/admin/incident-log/safety/{id}/update-status', [DashboardController::class, 'updateSafetyReportStatus'])->name('admin.incident.safety.update-status');
    Route::get('/admin/incident-log/export', [DashboardController::class, 'exportIncidentLogs'])->name('admin.incident-log.export');
    Route::get('/admin/personnel-status', [DashboardController::class, 'personnelStatus'])->name('admin.personnel-status');
    Route::get('/admin/resident-management', [DashboardController::class, 'residentManagement'])->name('admin.resident-management');
    Route::get('/admin/reports', [DashboardController::class, 'reportsIndex'])->name('admin.reports');
    Route::get('/admin/sos-alarms', [DashboardController::class, 'sosAlarmsIndex'])->name('admin.sos-alarms');
    Route::post('/admin/sos-alarms/{id}/action', [DashboardController::class, 'updateSosAlarmAction'])->name('admin.sos-alarms.action');
    Route::post('/admin/personnel-status', [DashboardController::class, 'storePersonnel'])
    ->name('admin.personnel-status.store');
    Route::put('/admin/personnel-status/{id}', [DashboardController::class, 'updatePersonnel'])
    ->name('admin.personnel-status.update');
    Route::post('/admin/dashboard/broadcast', [DashboardController::class, 'sendBroadcast'])->name('admin.dashboard.broadcast');
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/api/safety-status', [SafetyController::class, 'updateStatus']);
    Route::post('/dashboard/toggle-status', [DashboardController::class, 'toggleSafetyStatus'])->name('dashboard.toggle-status');
    Route::post('/dashboard/fire-help-request', [DashboardController::class, 'submitFireHelpRequest'])->name('dashboard.fire-help-request');

    Route::get('/profile', [ProfileController::class, 'index'])->name('my-profile');
    Route::get('/profile-alt', [ProfileController::class, 'index'])->name('profile');
    Route::match(['post', 'put'], '/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/emergency-contacts', [ContactController::class, 'index'])->name('emergency-contacts');

    Route::get('/safety-status', [SafetyController::class, 'index'])->name('safety-status');
    Route::post('/safety-status', [SafetyController::class, 'store'])->name('safety-status.store');

    Route::get('/mapping', [MappingController::class, 'index'])->name('mapping');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});