<?php

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\App\Http\Controllers\UserController;
use ContinueWithSocial\App\Http\Controllers\SocialAuthController;
use ContinueWithSocial\WpMVC\Routing\Route;

Route::group( 'users', function(){
    Route::post( '/', [ UserController::class, 'store' ] );
} );

Route::group( 'authenticate', function(){
    Route::post( '/social-token', [ SocialAuthController::class, 'authenticate_token' ] );
} );