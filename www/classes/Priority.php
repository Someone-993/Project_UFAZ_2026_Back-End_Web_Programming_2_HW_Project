<?php
declare(strict_types=1);

final class Priority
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
            (int) $row['idPriority'],
            (string) $row['namePriority'],
            (int) ($row['sortOrder'] ?? 0)
        );
    }

    /** @return list<self> */
    public static function all(): array
    {
        $stmt = Database::connection()->query(
            'SELECT idPriority, namePriority, sortOrder FROM priorities ORDER BY sortOrder, namePriority'
        );

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idPriority, namePriority, sortOrder FROM priorities WHERE idPriority = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }
}
