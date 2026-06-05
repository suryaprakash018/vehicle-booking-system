<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function user(): ?array
    {
        $user = Session::get('user');

        return is_array($user) ? $user : null;
    }

    public static function admin(): ?array
    {
        $admin = Session::get('admin');

        return is_array($admin) ? $admin : null;
    }

    public static function checkUser(): bool
    {
        return self::user() !== null;
    }

    public static function checkAdmin(): bool
    {
        return self::admin() !== null;
    }

    public static function loginUser(array $user): void
    {
        Session::regenerate();

        $payload = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) ($user['email'] ?? ''),
        ];

        Session::put('user', $payload);
        Session::put('user_id', $payload['id']);
        Session::put('user_name', $payload['name']);
    }

    public static function loginAdmin(array $admin): void
    {
        Session::regenerate();

        $payload = [
            'id' => (int) $admin['id'],
            'name' => (string) $admin['name'],
            'username' => (string) ($admin['username'] ?? ''),
        ];

        Session::put('admin', $payload);
        Session::put('admin_id', $payload['id']);
        Session::put('admin_name', $payload['name']);
    }

    public static function logoutUser(): void
    {
        Session::remove('user');
        Session::remove('user_id');
        Session::remove('user_name');
    }

    public static function logoutAdmin(): void
    {
        Session::remove('admin');
        Session::remove('admin_id');
        Session::remove('admin_name');
    }
}
