<?php
declare(strict_types=1);

final class Task
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $completedAt,
        public readonly ?string $dueDate,
        public readonly int $userId,
        public readonly ?int $folderId,
        public readonly int $categoryId,
        public readonly int $statusId,
        public readonly int $priorityId,
        public readonly ?string $categoryName = null,
        public readonly ?string $priorityName = null,
        public readonly ?string $statusName = null,
        public readonly ?string $folderName = null,
        public readonly array $tags = []
    ) {
    }

    public static function fromRow(array $row, array $tags = []): self
    {
        return new self(
            (int) $row['idTask'],
            (string) $row['titleTask'],
            $row['descriptionTask'] !== null ? (string) $row['descriptionTask'] : null,
            (string) $row['createdAt'],
            (string) $row['updatedAt'],
            $row['completedAt'] !== null ? (string) $row['completedAt'] : null,
            $row['dueDate'] !== null ? (string) $row['dueDate'] : null,
            (int) $row['idUser'],
            $row['idFolder'] !== null ? (int) $row['idFolder'] : null,
            (int) $row['idCategory'],
            (int) $row['idStatus'],
            (int) $row['idPriority'],
            isset($row['nameCategory']) ? (string) $row['nameCategory'] : null,
            isset($row['namePriority']) ? (string) $row['namePriority'] : null,
            isset($row['nameStatus']) ? (string) $row['nameStatus'] : null,
            isset($row['nameFolder']) ? (string) $row['nameFolder'] : null,
            $tags
        );
    }

    public static function find(int $id, int $userId): ?self
    {
        $sql = self::baseSelect() . ' WHERE t.idTask = :id AND t.idUser = :idUser GROUP BY t.idTask';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return self::fromRow($row, Tag::forTask($id));
    }

    /**
     * @param array<string, mixed> $filters
     * @return list<self>
     */
    public static function search(int $userId, array $filters): array
    {
        [$where, $params] = self::buildFilters($userId, $filters);
        $order = self::orderClause((string) ($filters['sort'] ?? 'due'));
        $sql = self::baseSelect() . ' WHERE ' . implode(' AND ', $where) . ' GROUP BY t.idTask ORDER BY ' . $order;
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        $tasks = [];
        foreach ($stmt->fetchAll() as $row) {
            $tagNames = $row['tagNames'] !== null && $row['tagNames'] !== ''
                ? explode('||', (string) $row['tagNames'])
                : [];
            $tags = array_map(
                static fn(string $name): Tag => new Tag(0, $name),
                $tagNames
            );
            $tasks[] = self::fromRow($row, $tags);
        }

        return $tasks;
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO tasks
                    (titleTask, descriptionTask, dueDate, completedAt, idUser, idFolder, idCategory, idStatus, idPriority)
                 VALUES
                    (:title, :description, :dueDate, :completedAt, :idUser, :idFolder, :idCategory, :idStatus, :idPriority)'
            );
            $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'dueDate' => $data['dueDate'],
                'completedAt' => $data['completedAt'],
                'idUser' => $data['userId'],
                'idFolder' => $data['folderId'],
                'idCategory' => $data['categoryId'],
                'idStatus' => $data['statusId'],
                'idPriority' => $data['priorityId'],
            ]);
            $id = (int) $pdo->lastInsertId();
            self::syncTags($id, $data['tagIds']);
            $pdo->commit();

            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, int $userId, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'UPDATE tasks
                 SET titleTask = :title,
                     descriptionTask = :description,
                     dueDate = :dueDate,
                     completedAt = :completedAt,
                     idFolder = :idFolder,
                     idCategory = :idCategory,
                     idStatus = :idStatus,
                     idPriority = :idPriority
                 WHERE idTask = :id AND idUser = :idUser'
            );
            $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'dueDate' => $data['dueDate'],
                'completedAt' => $data['completedAt'],
                'idFolder' => $data['folderId'],
                'idCategory' => $data['categoryId'],
                'idStatus' => $data['statusId'],
                'idPriority' => $data['priorityId'],
                'id' => $id,
                'idUser' => $userId,
            ]);
            self::syncTags($id, $data['tagIds']);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function updateStatus(int $id, int $userId, int $statusId): void
    {
        $completedId = Status::idByName('Completed');
        $completedAt = $statusId === $completedId ? date('Y-m-d H:i:s') : null;
        $stmt = Database::connection()->prepare(
            'UPDATE tasks
             SET idStatus = :idStatus, completedAt = :completedAt
             WHERE idTask = :id AND idUser = :idUser'
        );
        $stmt->execute([
            'idStatus' => $statusId,
            'completedAt' => $completedAt,
            'id' => $id,
            'idUser' => $userId,
        ]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM tasks WHERE idTask = :id AND idUser = :idUser'
        );
        $stmt->execute(['id' => $id, 'idUser' => $userId]);
    }

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    public static function statistics(int $userId, array $filters): array
    {
        [$where, $params] = self::buildFilters($userId, $filters, false);
        $whereSql = implode(' AND ', $where);
        $pdo = Database::connection();

        $totalStmt = $pdo->prepare("SELECT COUNT(*) FROM tasks t WHERE $whereSql");
        $totalStmt->execute($params);
        $total = (int) $totalStmt->fetchColumn();

        $completedId = Status::idByName('Completed') ?? 3;
        $cancelledId = Status::idByName('Cancelled') ?? 4;
        $archivedId = Status::idByName('Archived') ?? 5;

        $completedStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM tasks t WHERE $whereSql AND t.idStatus = :completedId"
        );
        $completedStmt->execute($params + ['completedId' => $completedId]);
        $completed = (int) $completedStmt->fetchColumn();

        $activeStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM tasks t
             WHERE $whereSql AND t.idStatus NOT IN (:cancelledId, :archivedId)"
        );
        $activeStmt->execute($params + ['cancelledId' => $cancelledId, 'archivedId' => $archivedId]);
        $active = (int) $activeStmt->fetchColumn();

        $overdueStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM tasks t
             WHERE $whereSql
               AND t.dueDate IS NOT NULL
               AND t.dueDate < NOW()
               AND t.idStatus NOT IN (:completedId, :cancelledId, :archivedId)"
        );
        $overdueStmt->execute($params + [
            'completedId' => $completedId,
            'cancelledId' => $cancelledId,
            'archivedId' => $archivedId,
        ]);
        $overdue = (int) $overdueStmt->fetchColumn();

        $upcomingStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM tasks t
             WHERE $whereSql
               AND t.dueDate IS NOT NULL
               AND t.dueDate >= NOW()
               AND t.dueDate <= DATE_ADD(NOW(), INTERVAL 7 DAY)
               AND t.idStatus NOT IN (:completedId, :cancelledId, :archivedId)"
        );
        $upcomingStmt->execute($params + [
            'completedId' => $completedId,
            'cancelledId' => $cancelledId,
            'archivedId' => $archivedId,
        ]);
        $upcoming = (int) $upcomingStmt->fetchColumn();

        return [
            'total' => $total,
            'completed' => $completed,
            'active' => $active,
            'overdue' => $overdue,
            'upcoming' => $upcoming,
            'completionRate' => $active > 0 ? round(($completed / $active) * 100, 1) : 0.0,
            'byStatus' => self::groupCount($whereSql, $params, 'statuses', 'idStatus', 'nameStatus', 'sortOrder'),
            'byPriority' => self::groupCount($whereSql, $params, 'priorities', 'idPriority', 'namePriority', 'sortOrder'),
            'byCategory' => self::groupCount($whereSql, $params, 'categories', 'idCategory', 'nameCategory', 'nameCategory', $userId),
            'byMonth' => self::monthlyProductivity($whereSql, $params, $completedId),
        ];
    }

    /** @param list<int> $tagIds */
    private static function syncTags(int $taskId, array $tagIds): void
    {
        $pdo = Database::connection();
        $delete = $pdo->prepare('DELETE FROM tasks_tags WHERE idTask = :idTask');
        $delete->execute(['idTask' => $taskId]);

        $insert = $pdo->prepare(
            'INSERT INTO tasks_tags (idTask, idTag) VALUES (:idTask, :idTag)'
        );
        foreach (array_unique($tagIds) as $tagId) {
            $insert->execute(['idTask' => $taskId, 'idTag' => $tagId]);
        }
    }

    private static function baseSelect(): string
    {
        return 'SELECT t.*,
                       c.nameCategory,
                       p.namePriority,
                       s.nameStatus,
                       f.nameFolder,
                       GROUP_CONCAT(tg.nameTag ORDER BY tg.nameTag SEPARATOR \'||\') AS tagNames
                FROM tasks t
                INNER JOIN categories c ON c.idCategory = t.idCategory
                INNER JOIN priorities p ON p.idPriority = t.idPriority
                INNER JOIN statuses s ON s.idStatus = t.idStatus
                LEFT JOIN folders f ON f.idFolder = t.idFolder
                LEFT JOIN tasks_tags tt ON tt.idTask = t.idTask
                LEFT JOIN tags tg ON tg.idTag = tt.idTag';
    }

    /**
     * @param array<string, mixed> $filters
     * @return array{0: list<string>, 1: array<string, mixed>}
     */
    private static function buildFilters(int $userId, array $filters, bool $includeArchiveToggle = true): array
    {
        $where = ['t.idUser = :idUser'];
        $params = ['idUser' => $userId];

        $query = trim((string) ($filters['q'] ?? ''));
        if ($query !== '') {
            $where[] = '(t.titleTask LIKE :qTitle OR t.descriptionTask LIKE :qDescription)';
            $like = '%' . $query . '%';
            $params['qTitle'] = $like;
            $params['qDescription'] = $like;
        }

        foreach (['status' => 'idStatus', 'priority' => 'idPriority', 'category' => 'idCategory', 'folder' => 'idFolder'] as $key => $column) {
            $value = $filters[$key] ?? '';
            if ($value !== '' && $value !== 'all' && ctype_digit((string) $value)) {
                $where[] = "t.$column = :$key";
                $params[$key] = (int) $value;
            }
        }

        $tag = $filters['tag'] ?? '';
        if ($tag !== '' && $tag !== 'all' && ctype_digit((string) $tag)) {
            $where[] = 'EXISTS (
                SELECT 1 FROM tasks_tags filter_tags
                WHERE filter_tags.idTask = t.idTask AND filter_tags.idTag = :tag
            )';
            $params['tag'] = (int) $tag;
        }

        $from = trim((string) ($filters['from'] ?? ''));
        if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $where[] = 'DATE(t.createdAt) >= :fromDate';
            $params['fromDate'] = $from;
        }

        $to = trim((string) ($filters['to'] ?? ''));
        if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $where[] = 'DATE(t.createdAt) <= :toDate';
            $params['toDate'] = $to;
        }

        if ($includeArchiveToggle) {
            $showArchived = ($filters['archived'] ?? '') === '1';
            $statusFilter = $filters['status'] ?? '';
            if (!$showArchived && ($statusFilter === '' || $statusFilter === 'all')) {
                $archivedId = Status::idByName('Archived');
                if ($archivedId !== null) {
                    $where[] = 't.idStatus <> :archivedHidden';
                    $params['archivedHidden'] = $archivedId;
                }
            }
        }

        return [$where, $params];
    }

    private static function orderClause(string $sort): string
    {
        return match ($sort) {
            'title' => 't.titleTask ASC',
            'priority' => 'p.sortOrder DESC, t.dueDate IS NULL, t.dueDate ASC',
            'status' => 's.sortOrder ASC, t.dueDate IS NULL, t.dueDate ASC',
            'created' => 't.createdAt DESC',
            'updated' => 't.updatedAt DESC',
            default => 't.dueDate IS NULL, t.dueDate ASC, p.sortOrder DESC',
        };
    }

    /**
     * @param array<string, mixed> $params
     * @return list<array{label: string, total: int}>
     */
    private static function groupCount(
        string $whereSql,
        array $params,
        string $table,
        string $idColumn,
        string $nameColumn,
        string $orderColumn,
        ?int $ownerId = null
    ): array {
        $sql = "SELECT lookup.$nameColumn AS label, COUNT(t.idTask) AS total
                FROM $table lookup
                LEFT JOIN tasks t ON t.$idColumn = lookup.$idColumn AND $whereSql
                GROUP BY lookup.$idColumn, lookup.$nameColumn, lookup.$orderColumn
                ORDER BY lookup.$orderColumn";
        if ($table === 'categories') {
            $sql = "SELECT lookup.$nameColumn AS label, COUNT(t.idTask) AS total
                    FROM $table lookup
                    LEFT JOIN tasks t ON t.$idColumn = lookup.$idColumn AND $whereSql
                    WHERE lookup.idUser = :categoryOwner
                    GROUP BY lookup.$idColumn, lookup.$nameColumn
                    ORDER BY lookup.$nameColumn";
            $params['categoryOwner'] = $ownerId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map(
            static fn(array $row): array => [
                'label' => (string) $row['label'],
                'total' => (int) $row['total'],
            ],
            $stmt->fetchAll()
        );
    }

    /**
     * @param array<string, mixed> $params
     * @return list<array{label: string, total: int}>
     */
    private static function monthlyProductivity(string $whereSql, array $params, int $completedId): array
    {
        $sql = "SELECT DATE_FORMAT(t.completedAt, '%Y-%m') AS label, COUNT(*) AS total
                FROM tasks t
                WHERE $whereSql
                  AND t.idStatus = :completedMonth
                  AND t.completedAt IS NOT NULL
                GROUP BY DATE_FORMAT(t.completedAt, '%Y-%m')
                ORDER BY label";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params + ['completedMonth' => $completedId]);

        return array_map(
            static fn(array $row): array => [
                'label' => (string) $row['label'],
                'total' => (int) $row['total'],
            ],
            $stmt->fetchAll()
        );
    }
}
