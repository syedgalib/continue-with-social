<?php

use function ContinueWithSocial\DI\string;

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\WpMVC\App;
use ContinueWithSocial\DI\Container;
use ContinueWithSocial\App\Contract\SocialAuthenticator;

function continue_with_social():App {
    return App::$instance;
}

function continue_with_social_config( string $config_key ) {
    return continue_with_social()::$config->get( $config_key );
}

function continue_with_social_app_config( string $config_key ) {
    return continue_with_social_config( "app.{$config_key}" );
}

function continue_with_social_version() {
    return continue_with_social_app_config( 'version' );
}

function continue_with_social_container():Container {
    return continue_with_social()::$container;
}

function continue_with_social_singleton( string $class ) {
    return continue_with_social_container()->get( $class );
}

function continue_with_social_url( string $url = '' ) {
    return continue_with_social()->get_url( $url );
}

function continue_with_social_dir( string $dir = '' ) {
    return continue_with_social()->get_dir( $dir );
}

function continue_with_social_render( string $content ) {
    //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo $content;
}

function continue_with_social_authenticator( string $key ): SocialAuthenticator  {
    $authenticators = continue_with_social_config( 'authenticators' );

    if ( ! isset( $authenticators[ $key ] ) ) {
        throw new Exception( esc_html__( 'The authenticator is not supported', 'continue-with-social' ), 422 );
    }

    $authenticator = continue_with_social_singleton( $authenticators[ $key ]['controller'] );

    if ( $authenticator instanceof SocialAuthenticator ) {
        return $authenticator;
    }

    throw new Exception( esc_html__( 'The authenticator is not supported', 'continue-with-social' ), 422 );
}