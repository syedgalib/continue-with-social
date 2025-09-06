<?php

namespace ContinueWithSocial\App\Authenticators;


defined( 'ABSPATH' ) || exit;

use WP_REST_Request;

use ContinueWithSocial\App\DTO\AuthenticatedUserDTO;
use ContinueWithSocial\App\Contract\SocialAuthenticator;
use ContinueWithSocial\WpMVC\RequestValidator\Validator;
use ContinueWithSocial\WpMVC\Exceptions\Exception;

class Google implements SocialAuthenticator {
    public static string $key = 'google';

    public function authenticate( Validator $validator, WP_REST_Request $request ): AuthenticatedUserDTO {
        $validator->validate(
            [
                'id_token' => 'required|string',
            ]
        );

        $id_token = $request->get_param( 'id_token' );

        $response = wp_remote_get( "https://oauth2.googleapis.com/tokeninfo?id_token={$id_token}" );

        if ( is_wp_error( $response ) ) {
            throw new Exception( wp_remote_retrieve_response_message( $response ), wp_remote_retrieve_response_code( $response ) );
        }

        $response_body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $response_body['error'] ) ) {
            throw new Exception( esc_html__( 'Invalid ID token', 'continue-with-social' ), 422 );
        }

        if ( continue_with_social_config( 'authenticators' )[ self::$key ]['client_id'] !== $response_body['aud'] ) {
            throw new Exception( esc_html__( 'Audience mismatch', 'continue-with-social' ), 422 );
        }

        return ( new AuthenticatedUserDTO() )
            ->set_email( $response_body['email'] )
            ->set_first_name( $response_body['given_name'] ?? '' )
            ->set_last_name( $response_body['family_name'] ?? '' )
            ->set_avatar_url( $response_body['picture'] ?? null )
            ->set_expires_at( $response_body['exp'] ?? null );
    }
}