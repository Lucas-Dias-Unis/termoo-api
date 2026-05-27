<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', '*'], // O '*' garante que qualquer rota aceite CORS

    'allowed_methods' => ['*'], // Permite POST, GET, OPTIONS, etc.

    'allowed_origins' => ['https://termorest.conradosal.com', 'http://localhost:8000' , 'http://127.0.0.1:8000'], // A origem exata do front-end

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'], // Permite todos os cabeçalhos (como Content-Type)

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
