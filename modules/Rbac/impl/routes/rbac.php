<?php

use Illuminate\Support\Facades\Route;
use Modules\Rbac\Impl\Controllers\RbacController;
use Modules\Rbac\Impl\Controllers\PermissionController;
use Modules\Rbac\Impl\Controllers\MenuController;
use Modules\Rbac\Impl\Controllers\RolePermissionController;

// Auth User Rbac Info
Route::prefix('rbac')->group(function () {
    Route::get('/my-permissions', [RbacController::class, 'myPermissions']);
    Route::get('/my-menus', [RbacController::class, 'myMenus']);
});

// Permissions CRUD
Route::prefix('rbac/permissions')->group(function () {
    Route::get('/', [PermissionController::class, 'index']);
    Route::post('/', [PermissionController::class, 'store']);
    Route::get('/{id}', [PermissionController::class, 'show']);
    Route::put('/{id}', [PermissionController::class, 'update']);
    Route::delete('/{id}', [PermissionController::class, 'destroy']);
});

// Menus CRUD
Route::prefix('rbac/menus')->group(function () {
    Route::get('/', [MenuController::class, 'index']);
    Route::post('/', [MenuController::class, 'store']);
    Route::get('/{id}', [MenuController::class, 'show']);
    Route::put('/{id}', [MenuController::class, 'update']);
    Route::delete('/{id}', [MenuController::class, 'destroy']);
});

// Role Permissions Mapping
Route::prefix('rbac/role-permissions')->group(function () {
    Route::get('/{roleId}', [RolePermissionController::class, 'show']);
    Route::post('/sync', [RolePermissionController::class, 'sync']);
});

?>
