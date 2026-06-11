<?php

use Illuminate\Support\Facades\Route;
use Modules\Commodity\Impl\Http\Controllers\CommodityController;

Route::prefix('api/commodities')->group(function () {
    Route::get('/', [CommodityController::class, 'index']);
    Route::post('/', [CommodityController::class, 'store']);
    Route::get('/{id}', [CommodityController::class, 'show']);
});
