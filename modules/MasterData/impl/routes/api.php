<?php

use Illuminate\Support\Facades\Route;
use Modules\MasterData\Impl\Http\Controllers\DepartmentController;

Route::prefix('api/master-data')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::get('/departments/{id}', [DepartmentController::class, 'show']);
});
