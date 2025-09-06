<?php

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\WpMVC\App;
use ContinueWithSocial\Database\Setup;

/**
 * Plugin Name:       Continue with Social
 * Description:       This plugin is build with WpMVC framework
 * Version:           0.0.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Tested up to:      6.8
 * Author:            WpMVC
 * Author URI:        http://github.com/wpmvc
 * License:           GPL v3 or later
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       continue-with-social
 * Domain Path:       /languages
 */

require_once __DIR__ . '/vendor/vendor-src/autoload.php';
require_once __DIR__ . '/app/Helpers/helper.php';

final class ContinueWithSocial {
    public static ContinueWithSocial $instance;

    public static function instance(): ContinueWithSocial {
        if ( empty( self::$instance ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function load() {
        // Run Activation Tasks
        register_activation_hook(
            __FILE__, function() {
                ( new Setup )->execute();
            } 
        );

        $application = App::instance();

        $application->boot( __FILE__, __DIR__ );

        /**
         * Fires once activated plugins have loaded.
         *
         */
        add_action(
            'plugins_loaded', function () use ( $application ): void {

                do_action( 'before_load_continue_with_social' );

                $application->load();

                do_action( 'after_load_continue_with_social' );
            }
        );
    }
}

ContinueWithSocial::instance()->load();
