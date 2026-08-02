<?php

use App\Http\Middleware\VerifyApiToken;
use Illuminate\Support\Facades\Route;


Route::middleware(VerifyApiToken::class)->prefix('api')->group(function () {
    require_once('department.php');
    require_once('position.php');
    require_once('division.php');
    require_once('role.php');
    require_once('business-location.php');
});

?>
