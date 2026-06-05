<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function countAll(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM users');
    }

    public function findByEmail(string $email): ?array
    {
        return $this->fetch(
            'SELECT * FROM users WHERE email = :email LIMIT 1',
            ['email' => $email]
        );
    }

    public function create(array $payload): int
    {
        $this->executeStatement(
            'INSERT INTO users (name, email, phone, password) VALUES (:name, :email, :phone, :password)',
            $payload
        );

        return $this->lastInsertId();
    }

    public function getAllWithBookingCounts(): array
    {
        return $this->fetchAll(
            "SELECT
                users.*,
                COUNT(bookings.id) AS total_bookings
             FROM users
             LEFT JOIN bookings ON bookings.user_id = users.id
             GROUP BY users.id, users.name, users.email, users.phone, users.password, users.created_at
             ORDER BY users.id DESC"
        );
    }
}
