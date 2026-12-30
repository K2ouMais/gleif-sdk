<?php

declare(strict_types=1);

return [
    'gleif-api' => [
        'url' => env('GLEIF_API_URL', 'https://api.gleif.org/api'),
        'connect_timeout' => env('GLEIF_API_CONNECT_TIMEOUT', 10),
        'request_timeout' => env('GLEIF_API_REQUEST_TIMEOUT', 30),
        'tries' => env('GLEIF_API_TRIES', 1),
        'retry_interval' => env('GLEIF_API_RETRY_INTERVAL', 100),
        'use_exponential_backoff' => env('GLEIF_API_USE_EXPONENTIAL_BACKOFF', true),
        'throw_on_max_tries' => env('GLEIF_API_THROW_ON_MAX_TRIES', true),
    ],
];
