<?php
declare(strict_types=1);

final class Tag
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $userId = 0
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['idTag'],
            (string) $row['nameTag'],
            (int) ($row['idUser'] ?? 0)
        );
    }

    /** @return list<self> */
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT idTag, nameTag, idUser
             FROM tags
             WHERE idUser = :idUser
             ORDER BY nameTag'
        );
        $stmt->execute(['idUser' => $userId]);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function findForUser(int $id, int $userId): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idTag, nameTag, idUser
             FROM tags
             WHERE idTag = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function findOrCreate(string $name, int $userId): self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idTag, nameTag, idUser
             FROM tags
             WHERE nameTag = :name AND idUser = :idUser'
        );
        $stmt->execute(['name' => $name, 'idUser' => $userId]);
        $row = $stmt->fetch();
        if ($row) {
            return self::fromRow($row);
        }

        $insert = Database::connection()->prepare(
            'INSERT INTO tags (nameTag, idUser) VALUES (:name, :idUser)'
        );
        $insert->execute(['name' => $name, 'idUser' => $userId]);

        return new self((int) Database::connection()->lastInsertId(), $name, $userId);
    }

    public static function create(string $name, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO tags (nameTag, idUser) VALUES (:name, :idUser)'
        );
        $stmt->execute(['name' => $name, 'idUser' => $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM tags WHERE idTag = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
    }

    /** @return list<self> */
    public static function forTask(int $taskId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT t.idTag, t.nameTag, t.idUser
             FROM tags t
             INNER JOIN tasks_tags tt ON tt.idTag = t.idTag
             WHERE tt.idTask = :idTask
             ORDER BY t.nameTag'
        );
        $stmt->execute(['idTask' => $taskId]);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function taskCount(int $id, int $userId): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*)
             FROM tasks_tags tt
             INNER JOIN tasks t ON t.idTask = tt.idTask
             WHERE tt.idTag = :id AND t.idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);

        return (int) $stmt->fetchColumn();
    }
}
