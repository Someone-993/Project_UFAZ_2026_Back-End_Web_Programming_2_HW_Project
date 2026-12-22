<?php
declare(strict_types=1);

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['idUser'],
            (string) $row['username'],
            (string) $row['email']
        );
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare(
            'SELECT idUser, username, email FROM users WHERE idUser = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    public static function findByLogin(string $login): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT idUser, username, email, password
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $stmt->execute([
            'username' => $login,
            'email' => $login,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function usernameExists(string $username): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM users WHERE username = :username'
        );
        $stmt->execute(['username' => $username]);

        return (bool) $stmt->fetchColumn();
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT 1 FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);

        return (bool) $stmt->fetchColumn();
    }

    public static function register(string $username, string $email, string $password): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password)
                 VALUES (:username, :email, :password)'
            );
            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $userId = (int) $pdo->lastInsertId();
            self::seedDefaults($userId);
            $pdo->commit();

            return $userId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function seedDefaults(int $userId): void
    {
        $pdo = Database::connection();
        $category = $pdo->prepare(
            'INSERT INTO categories (nameCategory, idUser) VALUES (:name, :idUser)'
        );
        foreach (['Studies', 'Work', 'Shopping', 'Home'] as $name) {
            $category->execute(['name' => $name, 'idUser' => $userId]);
        }

        $folder = $pdo->prepare(
            'INSERT INTO folders (nameFolder, idUser) VALUES (:name, :idUser)'
        );
        $folder->execute(['name' => 'Personal', 'idUser' => $userId]);
    }
}
