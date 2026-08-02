<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Impl\Controllers\AuthController;

Route::post('api/user/token', [AuthController::class, 'token']);

?>
