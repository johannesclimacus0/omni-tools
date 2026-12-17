<?php

declare(strict_types=1);

return [
    'base_url' => env('OMNI_BASE_URL', 'https://omni.top-academy.ru'),

    'timezone' => env('OMNI_TIMEZONE', 'Asia/Vladivostok'),

    'session_ttl' => (int) env('OMNI_SESSION_TTL', 1800),

    'http' => [
        'connect_timeout' => (int) env('OMNI_HTTP_CONNECT_TIMEOUT', 10),

        'timeout' => (int) env('OMNI_HTTP_TIMEOUT', 30),
    ],

    'session_lock_wait' => (int) env('OMNI_SESSION_LOCK_WAIT', 5),

    'session_lock_ttl' => (int) env('OMNI_SESSION_LOCK_TTL', 90),
];
