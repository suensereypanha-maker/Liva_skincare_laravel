<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AdminUserController;
use App\Http\Controllers\Backend\CategoryController;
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
        Route::post('/store', [AdminUserController::class, 'store'])->name('admins.store');
        Route::get('/admins/{admin}/edit', [AdminUserController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
        Route::get('/user-roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/user-roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/user-roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/user-roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/user-roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/user-roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    });
});
