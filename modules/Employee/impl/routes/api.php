<?php

use App\Http\Middleware\VerifyApiToken;
use Illuminate\Support\Facades\Route;

Route::middleware(VerifyApiToken::class)->prefix('api')->group(function () {
    require_once('employee.php');
});

?>
