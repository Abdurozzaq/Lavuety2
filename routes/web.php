<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GlobalConfigController;
use App\Http\Controllers\MenuMasterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use App\Models\GlobalConfig;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $registrationOpen = filter_var(GlobalConfig::get('registration_open', '1'), FILTER_VALIDATE_BOOLEAN);

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register') && $registrationOpen,
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'appName' => GlobalConfig::get('app_name', config('app.name')),
        'appTagline' => GlobalConfig::get('app_tagline', 'Enterprise Starter Kit'),
    ]);
});

Route::middleware(['auth', 'verified', 'permission:menu.dashboard.view'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware(['auth'])->patch('/profile/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme');

Route::middleware(['auth', 'verified', 'permission:menu.profile.view'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // POST + _method=patch: multipart/form-data on real PATCH often parses empty in PHP; POST fixes it (file uploads).
    Route::match(['patch', 'post'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'permission:menu.menus.manage'])->group(function () {
    Route::get('/menus', [MenuMasterController::class, 'index'])->name('menus.index');
    Route::post('/menus', [MenuMasterController::class, 'store'])->name('menus.store');
    Route::put('/menus/{menu}', [MenuMasterController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [MenuMasterController::class, 'destroy'])->name('menus.destroy');
});

Route::middleware(['auth', 'verified', 'permission:menu.users.manage'])->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}', [UserManagementController::class, 'updateProfile'])->name('users.update');
    Route::patch('/users/{user}/roles', [UserManagementController::class, 'updateRoles'])->name('users.updateRoles');
    Route::patch('/users/{user}/password', [UserManagementController::class, 'updatePassword'])->name('users.updatePassword');
});

Route::middleware(['auth', 'verified', 'permission:menu.roles.manage'])->group(function () {
    Route::get('/roles', [RoleManagementController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleManagementController::class, 'store'])->name('roles.store');
    Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleManagementController::class, 'destroy'])->name('roles.destroy');
});

Route::middleware(['auth', 'verified', 'permission:settings.global.manage'])->group(function () {
    Route::get('/settings', [GlobalConfigController::class, 'index'])->name('settings.index');
    Route::put('/settings', [GlobalConfigController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
