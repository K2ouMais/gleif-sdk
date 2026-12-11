<?php

declare(strict_types=1);

return [
    'gleif-api' => [
        'url' => env('GLEIF_API_URL', 'https://api.gleif.org/api'),
        'connect_timeout' => env('GLEIF_API_CONNECT_TIMEOUT', 10),
        'request_timeout' => env('GLEIF_API_REQUEST_TIMEOUT', 30),
        'tries' => env('GLEIF_API_TRIES', 1),
    ],
];
