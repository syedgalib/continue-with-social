<?php

namespace ContinueWithSocial\App\Models;

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\WpMVC\App;
use ContinueWithSocial\WpMVC\Database\Eloquent\Model;
use ContinueWithSocial\WpMVC\Database\Resolver;

class UserMeta extends Model {
    public static function get_table_name():string {
        return 'usermeta';
    }

    public function resolver():Resolver {
        return App::$container->get( Resolver::class );
    }
}