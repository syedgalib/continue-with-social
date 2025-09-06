<?php

namespace ContinueWithSocial\App\Providers;

defined( "ABSPATH" ) || exit;

use WP_User;
use ContinueWithSocial\WpMVC\Contracts\Provider;

class JWTProvider implements Provider {
    public function boot() {
        add_action( 'jwt_auth_token_before_dispatch', [ $this, 'add_additional_data_with_token' ], 10, 2 );
    }

    public function add_additional_data_with_token( array $data, WP_User $user ) {
        $data['id']         = $user->ID;
        $data['first_name'] = $user->first_name;
        $data['last_name']  = $user->last_name;
        $data['email']      = $user->user_email;
        $data['avatar']     = get_user_meta( $user->ID, 'cws_avatar', true );
        
        unset( $data['user_email'] );

        return $data;
    }
}