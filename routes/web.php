<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\VehicleController;

return [
    'home' => [
        'action' => [HomeController::class, 'index'],
    ],
    'login' => [
        'action' => [AuthController::class, 'login'],
        'middleware' => ['guest:user'],
    ],
    'register' => [
        'action' => [AuthController::class, 'register'],
        'middleware' => ['guest:user'],
    ],
    'logout' => [
        'action' => [AuthController::class, 'logout'],
        'middleware' => ['auth:user'],
    ],
    'vehicles' => [
        'action' => [VehicleController::class, 'index'],
    ],
    'book' => [
        'action' => [BookingController::class, 'create'],
        'middleware' => ['auth:user'],
    ],
    'dashboard' => [
        'action' => [DashboardController::class, 'index'],
        'middleware' => ['auth:user'],
    ],
];
