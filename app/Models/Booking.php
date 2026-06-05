<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Booking extends Model
{
    public function countAll(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM bookings');
    }

    public function countByStatuses(array $statuses): int
    {
        if ($statuses === []) {
            return 0;
        }

        $placeholders = [];
        $params = [];

        foreach (array_values($statuses) as $index => $status) {
            $placeholder = ':status_' . $index;
            $placeholders[] = $placeholder;
            $params['status_' . $index] = $status;
        }

        return (int) $this->fetchValue(
            'SELECT COUNT(*) FROM bookings WHERE status IN (' . implode(', ', $placeholders) . ')',
            $params
        );
    }

    public function getUserSummary(int $userId): array
    {
        return $this->fetch(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status IN ('Confirmed', 'Approved') THEN 1 ELSE 0 END) AS confirmed_count,
                SUM(CASE WHEN status IN ('Cancelled', 'Rejected') THEN 1 ELSE 0 END) AS cancelled_count,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_count
             FROM bookings
             WHERE user_id = :user_id",
            ['user_id' => $userId]
        ) ?? [
            'total' => 0,
            'pending_count' => 0,
            'confirmed_count' => 0,
            'cancelled_count' => 0,
            'completed_count' => 0,
        ];
    }

    public function getByUserId(int $userId): array
    {
        return $this->fetchAll(
            "SELECT
                bookings.*,
                vehicles.name AS vehicle_name,
                vehicles.brand,
                vehicles.type,
                vehicles.vehicle_no,
                vehicles.price_per_day
             FROM bookings
             INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
             WHERE bookings.user_id = :user_id
             ORDER BY bookings.id DESC",
            ['user_id' => $userId]
        );
    }

    public function getRecent(int $limit = 5): array
    {
        $limit = max(1, $limit);

        return $this->fetchAll(
            "SELECT
                bookings.*,
                users.name AS user_name,
                vehicles.name AS vehicle_name,
                vehicles.type AS vehicle_type
             FROM bookings
             INNER JOIN users ON users.id = bookings.user_id
             INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
             ORDER BY bookings.id DESC
             LIMIT {$limit}"
        );
    }

    public function findById(int $bookingId): ?array
    {
        return $this->fetch(
            'SELECT * FROM bookings WHERE id = :booking_id LIMIT 1',
            ['booking_id' => $bookingId]
        );
    }

    public function getAllForAdmin(array $filters = []): array
    {
        $sql = "SELECT
                    bookings.*,
                    users.name AS user_name,
                    users.email AS user_email,
                    users.phone AS user_phone,
                    vehicles.name AS vehicle_name,
                    vehicles.vehicle_no,
                    vehicles.type AS vehicle_type
                FROM bookings
                INNER JOIN users ON users.id = bookings.user_id
                INNER JOIN vehicles ON vehicles.id = bookings.vehicle_id
                WHERE 1 = 1";

        $params = [];

        if (($filters['status'] ?? '') !== '' && ($filters['status'] ?? '') !== 'All') {
            $normalizedStatus = normalize_booking_status((string) $filters['status']);

            if ($normalizedStatus === 'Confirmed') {
                $sql .= " AND bookings.status IN ('Confirmed', 'Approved')";
            } elseif ($normalizedStatus === 'Cancelled') {
                $sql .= " AND bookings.status IN ('Cancelled', 'Rejected')";
            } else {
                $sql .= ' AND bookings.status = :status';
                $params['status'] = $normalizedStatus;
            }
        }

        if (($filters['search'] ?? '') !== '') {
            $sql .= ' AND (
                users.name LIKE :search
                OR users.email LIKE :search
                OR vehicles.name LIKE :search
                OR vehicles.vehicle_no LIKE :search
            )';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY bookings.id DESC';

        return $this->fetchAll($sql, $params);
    }

    public function hasConflict(int $vehicleId, string $pickupDate, string $returnDate): bool
    {
        $count = $this->fetchValue(
            "SELECT COUNT(*)
             FROM bookings
             WHERE vehicle_id = :vehicle_id
             AND status IN ('Pending', 'Confirmed', 'Approved')
             AND NOT (:return_date < pickup_date OR :pickup_date > return_date)",
            [
                'vehicle_id' => $vehicleId,
                'pickup_date' => $pickupDate,
                'return_date' => $returnDate,
            ]
        );

        return (int) $count > 0;
    }

    public function create(array $payload): int
    {
        $this->executeStatement(
            "INSERT INTO bookings (
                user_id,
                vehicle_id,
                pickup_date,
                return_date,
                pickup_location,
                total_days,
                total_amount,
                status,
                message
            ) VALUES (
                :user_id,
                :vehicle_id,
                :pickup_date,
                :return_date,
                :pickup_location,
                :total_days,
                :total_amount,
                :status,
                :message
            )",
            $payload
        );

        return $this->lastInsertId();
    }

    public function updateStatus(int $bookingId, string $status): void
    {
        $this->executeStatement(
            'UPDATE bookings SET status = :status WHERE id = :booking_id',
            [
                'status' => $status,
                'booking_id' => $bookingId,
            ]
        );
    }
}
