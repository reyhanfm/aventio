<?php

use App\Http\Controllers\Master\MasterMenuSidebarController;
use App\Http\Controllers\Master\MasterPermissionController;
use App\Http\Controllers\Master\MasterRoleController;
use App\Http\Controllers\Master\MasterUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('master-user', MasterUserController::class)
        ->parameters(['master-user' => 'id']);

    Route::resource('master-role', MasterRoleController::class)
        ->parameters(['master-role' => 'id']);
    Route::get('master-role/{id}/permissions', [MasterRoleController::class, 'permissions'])
        ->name('master-role.permissions');
    Route::put('master-role/{id}/permissions', [MasterRoleController::class, 'syncPermissions'])
        ->name('master-role.permissions.sync');

    Route::resource('master-permission', MasterPermissionController::class)
        ->parameters(['master-permission' => 'id']);

    Route::resource('master-menu-sidebar', MasterMenuSidebarController::class)
        ->parameters(['master-menu-sidebar' => 'id']);
});

require __DIR__.'/auth.php';
