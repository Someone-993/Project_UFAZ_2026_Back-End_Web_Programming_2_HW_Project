<?php
declare(strict_types=1);

final class Status
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $sortOrder
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['idStatus'],
            (string) $row['nameStatus'],
            (int) ($row['sortOrder'] ?? 0)
        );
    }

    /** @return list<self> */
    public static function all(): array
    {
        $stmt = Database::connection()->query(
            'SELECT idStatus, nameStatus, sortOrder FROM statuses ORDER BY sortOrder, nameStatus'
        );

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idStatus, nameStatus, sortOrder FROM statuses WHERE idStatus = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function idByName(string $name): ?int
    {
        $stmt = Database::connection()->prepare(
            'SELECT idStatus FROM statuses WHERE nameStatus = :name'
        );
        $stmt->execute(['name' => $name]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }
}
