<?php

use Illuminate\Support\Facades\Route;
use Modules\MasterData\Impl\Controllers\BentukUsahaController;
use Modules\MasterData\Impl\Controllers\BadanUsahaController;
use Modules\MasterData\Impl\Controllers\KegiatanUsahaController;
use Modules\MasterData\Impl\Controllers\JenisKegiatanUsahaController;
use Modules\MasterData\Impl\Controllers\CountryController;
use Modules\MasterData\Impl\Controllers\ProvinceController;
use Modules\MasterData\Impl\Controllers\CityController;

Route::prefix('bentuk-usaha')->group(function () {
    Route::get('/', [BentukUsahaController::class, 'index']);
    Route::post('/', [BentukUsahaController::class, 'store']);
    Route::get('/{id}', [BentukUsahaController::class, 'show']);
    Route::put('/{id}', [BentukUsahaController::class, 'update']);
    Route::delete('/{id}', [BentukUsahaController::class, 'destroy']);
});

Route::prefix('badan-usaha')->group(function () {
    Route::get('/', [BadanUsahaController::class, 'index']);
    Route::post('/', [BadanUsahaController::class, 'store']);
    Route::get('/{id}', [BadanUsahaController::class, 'show']);
    Route::put('/{id}', [BadanUsahaController::class, 'update']);
    Route::delete('/{id}', [BadanUsahaController::class, 'destroy']);
});

Route::prefix('kegiatan-usaha')->group(function () {
    Route::get('/', [KegiatanUsahaController::class, 'index']);
    Route::post('/', [KegiatanUsahaController::class, 'store']);
    Route::get('/{id}', [KegiatanUsahaController::class, 'show']);
    Route::put('/{id}', [KegiatanUsahaController::class, 'update']);
    Route::delete('/{id}', [KegiatanUsahaController::class, 'destroy']);
});

Route::prefix('jenis-kegiatan-usaha')->group(function () {
    Route::get('/', [JenisKegiatanUsahaController::class, 'index']);
    Route::post('/', [JenisKegiatanUsahaController::class, 'store']);
    Route::get('/{id}', [JenisKegiatanUsahaController::class, 'show']);
    Route::put('/{id}', [JenisKegiatanUsahaController::class, 'update']);
    Route::delete('/{id}', [JenisKegiatanUsahaController::class, 'destroy']);
});

Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']);
    Route::post('/', [CountryController::class, 'store']);
    Route::get('/{id}', [CountryController::class, 'show']);
    Route::put('/{id}', [CountryController::class, 'update']);
    Route::delete('/{id}', [CountryController::class, 'destroy']);
});

Route::prefix('provinces')->group(function () {
    Route::get('/', [ProvinceController::class, 'index']);
    Route::post('/', [ProvinceController::class, 'store']);
    Route::get('/{id}', [ProvinceController::class, 'show']);
    Route::put('/{id}', [ProvinceController::class, 'update']);
    Route::delete('/{id}', [ProvinceController::class, 'destroy']);
});

Route::prefix('cities')->group(function () {
    Route::get('/', [CityController::class, 'index']);
    Route::post('/', [CityController::class, 'store']);
    Route::get('/{id}', [CityController::class, 'show']);
    Route::put('/{id}', [CityController::class, 'update']);
    Route::delete('/{id}', [CityController::class, 'destroy']);
});

// Custom nested routes for country and province geolocation lookup
Route::get('countries/{uuid_country}/provinces', [ProvinceController::class, 'getByCountryUuid']);
Route::get('countries/{uuid_country}/provinces/{uuid_province}/cities', [CityController::class, 'getByProvinceUuid']);

?>
