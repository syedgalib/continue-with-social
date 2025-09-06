<?php

namespace ContinueWithSocial\App\Http\Controllers;


defined( "ABSPATH" ) || exit;

use ContinueWithSocial\App\DTO\AuthenticatedUserDTO;
use ContinueWithSocial\Hidehalo\Nanoid\Client;
use ContinueWithSocial\App\JWT\JWT;
use ContinueWithSocial\App\Http\Controllers\Controller;
use ContinueWithSocial\WpMVC\Exceptions\Exception;
use ContinueWithSocial\WpMVC\Routing\Response;
use ContinueWithSocial\WpMVC\RequestValidator\Validator;
use WP_REST_Request;

class SocialAuthController extends Controller {
    public function authenticate_token( Validator $validator, WP_REST_Request $request ): array {
        $validator->validate(
            [
                'token_type' => 'required|string',
            ]
        );

        $authenticator      = continue_with_social_authenticator( $request->get_param( 'token_type' ) );
        $authenticated_user = $authenticator->authenticate( $validator, $request );

        if ( empty( $authenticated_user->get_email() ) ) {
            throw new Exception( esc_html__( 'Email is required', 'continue-with-social' ), 422 );
        }

        $wp_user     = get_user_by( 'email', $authenticated_user->get_email() );
        $is_new_user = false;

        if ( false === $wp_user ) {
            $wp_user     = $this->create_wp_user( $authenticated_user );
            $is_new_user = true;
        }

        $data = JWT::generate_jwt_token( $wp_user );

        $data['is_new_user'] = $is_new_user;

        return Response::send( $data );
    }

    public function create_wp_user( AuthenticatedUserDTO $userDTO ) {
        $username = $this->generate_username( $userDTO->get_email() );

        if ( username_exists( $username ) ) {
            throw new Exception( 'Could not create the user, please try again', 403 );
        }

        $password = wp_generate_password( 12, true );

        // Prepare user data
        $user_data = [
            'user_login' => $username,
            'user_pass'  => $password,
            'user_email' => $userDTO->get_email(),
            'first_name' => $userDTO->get_first_name() ?? '',
            'last_name'  => $userDTO->get_last_name() ?? '',
            'role'       => 'subscriber',
        ];

        // Insert user
        $user_id = wp_insert_user( $user_data );

        if ( is_wp_error( $user_id ) ) {
            throw new Exception( $user_id->get_error_message(), $user_id->get_error_code() );
        }

        // Add custom meta data
        if (  $userDTO->get_avatar_url() ) {
            update_user_meta( $user_id, 'cws_avatar', $userDTO->get_avatar_url() );
        }

        return get_user_by( 'id', $user_id );
    }

    private function generate_username( string $email ): string {
        $username = strstr( $email, '@', true );

        // Sanitize username
        $username = sanitize_user( $username, true );

        // Fallback if the username is empty
        if ( empty( $username ) ) {
            $username = 'user';
        }

        $client = new Client();
        $id     = $client->formattedId( $alphabet = '0123456789', $size = 21 );

        return "{$username}{$id}";
    }
}