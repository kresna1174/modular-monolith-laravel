<?php

use Illuminate\Support\Facades\Route;
use Modules\Procurement\Impl\Http\Controllers\ProcurementController;

Route::prefix('api/procurement')->group(function () {
    Route::get('/orders', [ProcurementController::class, 'index']);
    Route::post('/orders', [ProcurementController::class, 'store']);
});
