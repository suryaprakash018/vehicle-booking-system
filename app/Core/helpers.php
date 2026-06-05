<?php
declare(strict_types=1);

use App\Core\Application;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;

function app(): Application
{
    return $GLOBALS['appInstance'];
}

function config(string $key, mixed $default = null): mixed
{
    return app()->config($key, $default);
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) config('base_url', ''), '/');
    $path = trim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base;
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function asset_url(string $path): string
{
    return base_url('public/assets/' . ltrim($path, '/'));
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function old(array $form, string $key, mixed $default = ''): mixed
{
    return $form[$key] ?? $default;
}

function form_error(array $errors, string $field): ?string
{
    $message = $errors[$field] ?? null;

    return is_string($message) ? $message : null;
}

function route_is(string ...$routeNames): bool
{
    return in_array(app()->routeName(), $routeNames, true);
}

function current_user(): ?array
{
    return Auth::user();
}

function current_admin(): ?array
{
    return Auth::admin();
}

function user_signed_in(): bool
{
    return Auth::checkUser();
}

function admin_signed_in(): bool
{
    return Auth::checkAdmin();
}

function csrf_field(): string
{
    return sprintf('<input type="hidden" name="_token" value="%s">', e(Csrf::token()));
}

function flash_message(): ?array
{
    $message = Session::pullFlash('message');

    return is_array($message) ? $message : null;
}

function normalize_booking_status(string $status): string
{
    return match (strtolower(trim($status))) {
        'approved', 'confirmed' => 'Confirmed',
        'rejected', 'cancelled' => 'Cancelled',
        'completed' => 'Completed',
        default => 'Pending',
    };
}

function booking_status_class(string $status): string
{
    return match (normalize_booking_status($status)) {
        'Confirmed' => 'badge-soft-success',
        'Cancelled' => 'badge-soft-danger',
        'Completed' => 'badge-soft-primary',
        default => 'badge-soft-warning',
    };
}

function availability_class(string $status): string
{
    return match (strtolower(trim($status))) {
        'available' => 'badge-soft-success',
        'maintenance' => 'badge-soft-warning',
        default => 'badge-soft-secondary',
    };
}

function currency(int|float|string $amount): string
{
    return 'Rs. ' . number_format((float) $amount, 0);
}

function format_date(string $date): string
{
    $timestamp = strtotime($date);

    return $timestamp ? date('d M Y', $timestamp) : $date;
}

function vehicle_photo_url(array $vehicle): string
{
    $name = strtolower(trim((string) ($vehicle['name'] ?? '')));
    $brand = strtolower(trim((string) ($vehicle['brand'] ?? '')));
    $type = strtolower(trim((string) ($vehicle['type'] ?? '')));
    $lookup = $name . ' ' . $brand . ' ' . $type;

    if (str_contains($lookup, 'royal enfield') || str_contains($lookup, 'motorcycle') || ($type === 'bike')) {
        return 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1200&q=80';
    }

    if (str_contains($lookup, 'scooter') || str_contains($lookup, 'activa')) {
        return 'https://images.unsplash.com/photo-1564940163815-39901806d43e?auto=format&fit=crop&w=1200&q=80';
    }

    if (str_contains($lookup, 'innova') || str_contains($type, 'suv') || str_contains($lookup, 'jeep')) {
        return 'https://images.unsplash.com/photo-1639280791656-5f8506ff21d2?auto=format&fit=crop&w=1200&q=80';
    }

    if (str_contains($lookup, 'swift') || str_contains($type, 'sedan') || str_contains($type, 'car')) {
        return 'https://images.unsplash.com/photo-1722088354375-3c64b4d994b6?auto=format&fit=crop&w=1200&q=80';
    }

    return 'https://images.unsplash.com/photo-1693532331766-bfcec4163ce4?auto=format&fit=crop&w=1200&q=80';
}

function vehicle_fuel_label(array $vehicle): string
{
    $name = strtolower(trim((string) ($vehicle['name'] ?? '')));
    $type = strtolower(trim((string) ($vehicle['type'] ?? '')));

    if (str_contains($name, 'royal enfield') || str_contains($type, 'bike') || str_contains($type, 'motorcycle')) {
        return 'Petrol';
    }

    if (str_contains($name, 'activa') || str_contains($type, 'scooter')) {
        return 'Petrol';
    }

    if (str_contains($name, 'innova') || str_contains($type, 'suv')) {
        return 'Diesel';
    }

    return 'Petrol';
}

function vehicle_transmission_label(array $vehicle): string
{
    $name = strtolower(trim((string) ($vehicle['name'] ?? '')));
    $type = strtolower(trim((string) ($vehicle['type'] ?? '')));

    if (str_contains($name, 'royal enfield') || str_contains($type, 'bike') || str_contains($type, 'motorcycle')) {
        return 'Manual';
    }

    if (str_contains($name, 'activa') || str_contains($type, 'scooter')) {
        return 'Automatic';
    }

    if (str_contains($name, 'swift') || str_contains($type, 'sedan')) {
        return 'Manual';
    }

    return 'Automatic';
}

function vehicle_rating(array $vehicle): string
{
    $name = strtolower(trim((string) ($vehicle['name'] ?? '')));
    $type = strtolower(trim((string) ($vehicle['type'] ?? '')));

    if (str_contains($name, 'innova') || str_contains($type, 'suv')) {
        return '4.9';
    }

    if (str_contains($name, 'royal enfield') || str_contains($type, 'bike') || str_contains($type, 'motorcycle')) {
        return '4.8';
    }

    if (str_contains($name, 'activa') || str_contains($type, 'scooter')) {
        return '4.6';
    }

    return '4.7';
}

function price_range_options(): array
{
    return [
        '' => 'All prices',
        '0-1500' => 'Up to Rs. 1,500',
        '1501-3000' => 'Rs. 1,501 - Rs. 3,000',
        '3001-5000' => 'Rs. 3,001 - Rs. 5,000',
        '5001+' => 'Rs. 5,001+',
    ];
}

function price_range_bounds(string $value): array
{
    return match ($value) {
        '0-1500' => ['min' => null, 'max' => 1500],
        '1501-3000' => ['min' => 1501, 'max' => 3000],
        '3001-5000' => ['min' => 3001, 'max' => 5000],
        '5001+' => ['min' => 5001, 'max' => null],
        default => ['min' => null, 'max' => null],
    };
}

function booking_status_options(): array
{
    return ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
}

function availability_options(): array
{
    return ['Available', 'Booked', 'Maintenance'];
}
