<?php

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\App\Authenticators\Google;

return [
    'google' => [
        'controller' => Google::class,
        'client_id'  => '113925295464-sd5t866gct02tjrkk7m7tnpbdss45dpd.apps.googleusercontent.com',
    ],
];