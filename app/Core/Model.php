<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Model
{
    public function __construct(protected Application $app)
    {
    }

    protected function db(): PDO
    {
        return $this->app->db();
    }

    protected function fetch(string $sql, array $params = []): ?array
    {
        $statement = $this->db()->prepare($sql);
        $statement->execute($params);
        $result = $statement->fetch();

        return is_array($result) ? $result : null;
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $statement = $this->db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    protected function fetchValue(string $sql, array $params = []): mixed
    {
        $statement = $this->db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchColumn();
    }

    protected function executeStatement(string $sql, array $params = []): bool
    {
        $statement = $this->db()->prepare($sql);

        return $statement->execute($params);
    }

    protected function lastInsertId(): int
    {
        return (int) $this->db()->lastInsertId();
    }
}
