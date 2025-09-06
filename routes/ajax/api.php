<?php

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\App\Http\Controllers\UserController;
use ContinueWithSocial\WpMVC\Routing\Ajax;

Ajax::get( 'user/{id}', [UserController::class, 'index'], ['admin'] );
