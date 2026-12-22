<?php
declare(strict_types=1);

final class Category
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $userId
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['idCategory'],
            (string) $row['nameCategory'],
            (int) $row['idUser']
        );
    }

    /** @return list<self> */
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT idCategory, nameCategory, idUser
             FROM categories
             WHERE idUser = :idUser
             ORDER BY nameCategory'
        );
        $stmt->execute(['idUser' => $userId]);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function findForUser(int $id, int $userId): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idCategory, nameCategory, idUser
             FROM categories
             WHERE idCategory = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function create(string $name, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (nameCategory, idUser) VALUES (:name, :idUser)'
        );
        $stmt->execute(['name' => $name, 'idUser' => $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM categories WHERE idCategory = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
    }

    public static function taskCount(int $id, int $userId): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM tasks WHERE idCategory = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);

        return (int) $stmt->fetchColumn();
    }
}
