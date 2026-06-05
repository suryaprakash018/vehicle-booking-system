<?php
declare(strict_types=1);

return [
    'name' => 'RideReserve',
    'timezone' => 'Asia/Kolkata',
    'session' => [
        'name' => 'ride_reserve_session',
        'lifetime' => 7200,
        'path' => __DIR__ . '/../storage/sessions',
    ],
];
