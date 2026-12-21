<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default admin panel account
    |--------------------------------------------------------------------------
    |
    | Used by `php artisan app:create-admin` and by DefaultAdminSeeder to
    | bootstrap the administrator of the /admin panel. Empty values fall back
    | to the built-in defaults (admin / admin@imit.local) or make the command
    | ask for the password (or generate a random one).
    |
    */

    'default' => [
        'name' => env('ADMIN_LOGIN'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
