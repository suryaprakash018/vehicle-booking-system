<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Vehicle extends Model
{
    public function countAll(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM vehicles');
    }

    public function getTypes(): array
    {
        $rows = $this->fetchAll('SELECT DISTINCT type FROM vehicles ORDER BY type ASC');

        return array_map(
            static fn (array $row): string => (string) $row['type'],
            $rows
        );
    }

    public function getFeatured(int $limit = 3): array
    {
        $limit = max(1, $limit);

        return $this->fetchAll(
            "SELECT * FROM vehicles
             WHERE availability_status = 'Available'
             ORDER BY id DESC
             LIMIT {$limit}"
        );
    }

    public function findById(int $vehicleId): ?array
    {
        return $this->fetch(
            'SELECT * FROM vehicles WHERE id = :vehicle_id LIMIT 1',
            ['vehicle_id' => $vehicleId]
        );
    }

    public function search(array $filters = []): array
    {
        $sql = 'SELECT * FROM vehicles WHERE 1 = 1';
        $params = [];

        if (($filters['search'] ?? '') !== '') {
            $sql .= ' AND (
                name LIKE :search
                OR brand LIKE :search
                OR type LIKE :search
                OR vehicle_no LIKE :search
            )';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (($filters['type'] ?? '') !== '' && ($filters['type'] ?? '') !== 'All') {
            $sql .= ' AND type = :type';
            $params['type'] = $filters['type'];
        }

        if (($filters['availability'] ?? '') !== '' && ($filters['availability'] ?? '') !== 'All') {
            $sql .= ' AND availability_status = :availability_status';
            $params['availability_status'] = $filters['availability'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && is_numeric((string) $filters['min_price'])) {
            $sql .= ' AND price_per_day >= :min_price';
            $params['min_price'] = (int) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && is_numeric((string) $filters['max_price'])) {
            $sql .= ' AND price_per_day <= :max_price';
            $params['max_price'] = (int) $filters['max_price'];
        }

        $sql .= ' ORDER BY id DESC';

        return $this->fetchAll($sql, $params);
    }

    public function create(array $payload): int
    {
        $this->executeStatement(
            "INSERT INTO vehicles (
                name,
                brand,
                vehicle_no,
                type,
                seats,
                price_per_day,
                availability_status,
                description
            ) VALUES (
                :name,
                :brand,
                :vehicle_no,
                :type,
                :seats,
                :price_per_day,
                :availability_status,
                :description
            )",
            $payload
        );

        return $this->lastInsertId();
    }

    public function update(int $vehicleId, array $payload): void
    {
        $payload['vehicle_id'] = $vehicleId;

        $this->executeStatement(
            "UPDATE vehicles SET
                name = :name,
                brand = :brand,
                vehicle_no = :vehicle_no,
                type = :type,
                seats = :seats,
                price_per_day = :price_per_day,
                availability_status = :availability_status,
                description = :description
             WHERE id = :vehicle_id",
            $payload
        );
    }

    public function syncAvailabilityStatus(int $vehicleId): void
    {
        $this->executeStatement(
            "UPDATE vehicles
             SET availability_status = CASE
                 WHEN EXISTS (
                     SELECT 1
                     FROM bookings
                     WHERE bookings.vehicle_id = vehicles.id
                     AND bookings.status IN ('Pending', 'Confirmed', 'Approved')
                 ) THEN 'Booked'
                 ELSE 'Available'
             END
             WHERE id = :vehicle_id
             AND availability_status <> 'Maintenance'",
            ['vehicle_id' => $vehicleId]
        );
    }

    public function delete(int $vehicleId): void
    {
        $this->executeStatement(
            'DELETE FROM vehicles WHERE id = :vehicle_id',
            ['vehicle_id' => $vehicleId]
        );
    }
}
