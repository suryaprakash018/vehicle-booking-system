<?php
declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\BookingController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\UserController;
use App\Controllers\Admin\VehicleController;

return [
    'admin.login' => [
        'action' => [AuthController::class, 'login'],
        'middleware' => ['guest:admin'],
    ],
    'admin.logout' => [
        'action' => [AuthController::class, 'logout'],
        'middleware' => ['auth:admin'],
    ],
    'admin.dashboard' => [
        'action' => [DashboardController::class, 'index'],
        'middleware' => ['auth:admin'],
    ],
    'admin.vehicles' => [
        'action' => [VehicleController::class, 'index'],
        'middleware' => ['auth:admin'],
    ],
    'admin.bookings' => [
        'action' => [BookingController::class, 'index'],
        'middleware' => ['auth:admin'],
    ],
    'admin.users' => [
        'action' => [UserController::class, 'index'],
        'middleware' => ['auth:admin'],
    ],
];
