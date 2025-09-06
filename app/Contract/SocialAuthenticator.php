<?php

namespace ContinueWithSocial\App\Contract;


defined( 'ABSPATH' ) || exit;

use WP_REST_Request;
use ContinueWithSocial\WpMVC\RequestValidator\Validator;
use ContinueWithSocial\App\DTO\AuthenticatedUserDTO;

interface SocialAuthenticator {
    public function authenticate( Validator $validator, WP_REST_Request $request ): AuthenticatedUserDTO ;
}

