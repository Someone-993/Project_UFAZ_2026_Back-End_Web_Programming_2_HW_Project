<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$filters = request_filters($_GET ?: ($_SESSION['dashboard_filters'] ?? []), 'dashboard_filters');
$tasks = Task::search($userId, $filters);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="tasks_export_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['ID', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Folder', 'Tags', 'Due date', 'Created', 'Updated']);

foreach ($tasks as $task) {
    fputcsv($out, [
        $task->id,
        $task->title,
        $task->description,
        $task->categoryName,
        $task->priorityName,
        $task->statusName,
        $task->folderName,
        implode(', ', array_map(static fn(Tag $tag): string => $tag->name, $task->tags)),
        $task->dueDate,
        $task->createdAt,
        $task->updatedAt,
    ]);
}

fclose($out);
exit;
