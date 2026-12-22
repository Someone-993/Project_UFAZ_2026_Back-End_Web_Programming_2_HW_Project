<?php
declare(strict_types=1);

final class Folder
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
            (int) $row['idFolder'],
            (string) $row['nameFolder'],
            (int) $row['idUser']
        );
    }

    /** @return list<self> */
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT idFolder, nameFolder, idUser
             FROM folders
             WHERE idUser = :idUser
             ORDER BY nameFolder'
        );
        $stmt->execute(['idUser' => $userId]);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idFolder, nameFolder, idUser FROM folders WHERE idFolder = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function create(string $name, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO folders (nameFolder, idUser) VALUES (:name, :idUser)'
        );
        $stmt->execute(['name' => $name, 'idUser' => $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM folders WHERE idFolder = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
    }

    public static function taskCount(int $id): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM tasks WHERE idFolder = :id'
        );
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn();
    }
}
