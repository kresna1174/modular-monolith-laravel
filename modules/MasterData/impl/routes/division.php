<?php

use Illuminate\Support\Facades\Route;
use Modules\MasterData\Impl\Controllers\DivisionController;

Route::prefix('divisions')->group(function () {
    Route::get('/', [DivisionController::class, 'index']);
    Route::post('/', [DivisionController::class, 'store']);
    Route::get('/{id}', [DivisionController::class, 'show']);
    Route::put('/{id}', [DivisionController::class, 'update']);
    Route::delete('/{id}', [DivisionController::class, 'destroy']);
});

?>
