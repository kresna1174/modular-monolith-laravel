<?php

use Illuminate\Support\Facades\Route;
use Modules\Vendor\Impl\Http\Controllers\VendorController;

Route::prefix('api/vendors')->group(function () {
    Route::get('/', [VendorController::class, 'index']);
    Route::post('/', [VendorController::class, 'store']);
    Route::get('/{id}', [VendorController::class, 'show']);
});
