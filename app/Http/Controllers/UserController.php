<?php

namespace ContinueWithSocial\App\Http\Controllers;

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\WpMVC\Exceptions\Exception;
use ContinueWithSocial\WpMVC\Routing\Response;
use ContinueWithSocial\WpMVC\RequestValidator\Validator;
use WP_REST_Request;

class UserController extends Controller {

    public function store( Validator $validator, WP_REST_Request $request ): array {
        return Response::send(
            [
                "message" => 'Looks good.'
            ]
        );
    }
}