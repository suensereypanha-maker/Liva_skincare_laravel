<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AdminUserController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\RoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest:admin')->group(function (): void {
        Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function (): void {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::get('/all-User-admins', [AdminUserController::class, 'index'])->name('admins.index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('admins.create');
        Route::get('/user-roles', [RoleController::class, 'index'])->name('roles.index');

    });
});
