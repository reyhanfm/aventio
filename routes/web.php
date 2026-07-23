<?php

use App\Http\Controllers\Master\MasterMenuSidebarController;
use App\Http\Controllers\Master\MasterPermissionController;
use App\Http\Controllers\Master\MasterRoleController;
use App\Http\Controllers\Master\MasterUserController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalUsers' => User::count(),
        'totalRoles' => Role::count(),
        'totalPermissions' => Permission::count(),
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('master-user', MasterUserController::class)
        ->parameters(['master-user' => 'id'])
        ->except(['create', 'edit']);

    Route::resource('master-role', MasterRoleController::class)
        ->parameters(['master-role' => 'id'])
        ->except(['create', 'edit']);
    Route::get('master-role/{id}/permissions', [MasterRoleController::class, 'permissions'])
        ->name('master-role.permissions');
    Route::put('master-role/{id}/permissions', [MasterRoleController::class, 'syncPermissions'])
        ->name('master-role.permissions.sync');

    Route::resource('master-permission', MasterPermissionController::class)
        ->parameters(['master-permission' => 'id'])
        ->except(['create', 'edit']);

    Route::resource('master-menu-sidebar', MasterMenuSidebarController::class)
        ->parameters(['master-menu-sidebar' => 'id'])
        ->except(['create', 'edit']);
});

require __DIR__.'/auth.php';
