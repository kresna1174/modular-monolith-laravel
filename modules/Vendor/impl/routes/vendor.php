<?php

use Illuminate\Support\Facades\Route;
use Modules\Vendor\Impl\Controllers\VendorController;

Route::prefix('vendors')->group(function () {
    Route::get('/', [VendorController::class, 'index']);
    Route::post('/', [VendorController::class, 'store']);
    Route::get('/{id}', [VendorController::class, 'show']);
    Route::put('/{id}', [VendorController::class, 'update']);
    Route::delete('/{id}', [VendorController::class, 'destroy']);
    
    // Custom action endpoint (Approve, Reject, Revision)
    Route::post('/{id}/action', [VendorController::class, 'action']);
});

?>
