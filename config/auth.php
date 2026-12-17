<?php

use App\Models\Client;
use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Valores predeterminados
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [

        // Panel interno: administradores y empleados
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Tienda online: clientes compradores
        'client' => [
            'driver' => 'session',
            'provider' => 'clients',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [

        // Usuarios internos
        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],

        // Clientes de la tienda
        'clients' => [
            'driver' => 'eloquent',
            'model' => Client::class,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Recuperación de contraseñas
    |--------------------------------------------------------------------------
    */

    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],

        'clients' => [
            'provider' => 'clients',
            'table' => 'client_password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tiempo de confirmación de contraseña
    |--------------------------------------------------------------------------
    */

    'password_timeout' => env(
        'AUTH_PASSWORD_TIMEOUT',
        10800
    ),

];
