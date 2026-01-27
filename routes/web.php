<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataCollectController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UpdateController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SupportMiddleware;
use App\Http\Middleware\ManagerMiddleware;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard Routes (require authentication)
Route::middleware([SupportMiddleware::class])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
    Route::get('/dashboard/manager', [DashboardController::class, 'managerDashboard'])->name('dashboard.manager');
    Route::get('/dashboard/support', [DashboardController::class, 'supportDashboard'])->name('dashboard.support');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password.update');
});

// Data Collection Routes
Route::middleware('permission:add_data')->group(function () {
    Route::get('/data/collect', [DataCollectController::class, 'showForm'])->name('data.collect');
    Route::post('/data/collect', [DataCollectController::class, 'store']);
});

// Data Management Routes
Route::middleware('permission:view_all_data')->group(function () {
    Route::get('/data/table', [DashboardController::class, 'dataTable'])->name('data.table');
    Route::get('/fetch-table-data', [UpdateController::class, 'fetchTableData'])->name('fetch.table.data');
});

// Data Edit Routes
Route::middleware('permission:edit_data')->group(function () {
    Route::get('/data/edit/{id}', [DataCollectController::class, 'edit'])->name('data.edit');
    Route::put('/data/update/{id}', [DataCollectController::class, 'update'])->name('data.update');
});

// Data Delete Routes
Route::middleware('permission:delete_data')->group(function () {
    Route::delete('/data/delete/{id}', [DataCollectController::class, 'destroy'])->name('data.delete');
    Route::post('/data/clear-all', [DataCollectController::class, 'clearAll'])->name('data.clear-all');
});

// Export Routes
Route::middleware('permission:export_excel')->group(function () {
    Route::get('/export', [ImportExportController::class, 'export'])->name('export');
});

// User Management Routes
Route::middleware('permission:manage_users')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserManagementController::class, 'update'])->name('users.update');
    Route::put('/users/{id}/role', [UserManagementController::class, 'updateRole'])->name('users.update-role');
    Route::post('/users/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');
});

// Settings Routes
Route::middleware('permission:manage_settings')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/buildings', [SettingsController::class, 'storeBuilding'])->name('settings.buildings.store');
    Route::put('/settings/buildings/{id}', [SettingsController::class, 'updateBuilding'])->name('settings.buildings.update');
    Route::delete('/settings/buildings/{id}', [SettingsController::class, 'destroyBuilding'])->name('settings.buildings.destroy');
    Route::post('/settings/device-types', [SettingsController::class, 'storeDeviceType'])->name('settings.device-types.store');
    Route::put('/settings/device-types/{id}', [SettingsController::class, 'updateDeviceType'])->name('settings.device-types.update');
    Route::delete('/settings/device-types/{id}', [SettingsController::class, 'destroyDeviceType'])->name('settings.device-types.destroy');
    Route::get('/settings/permissions', [SettingsController::class, 'permissions'])->name('settings.permissions');
    Route::post('/settings/permissions', [SettingsController::class, 'updatePermissions'])->name('settings.permissions.update');
});

// Run Migrations 
use Illuminate\Support\Facades\Artisan;

Route::get('/migrate', function () {
    Artisan::call('migrate', ['--force' => true]);
    return "Migrations executed successfully!";
});

