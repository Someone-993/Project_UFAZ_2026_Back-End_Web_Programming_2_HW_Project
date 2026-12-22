<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

csrf_verify();

$id = (int) ($_POST['id'] ?? 0);
$userId = current_user_id();

if ($id < 1 || !Task::find($id, $userId)) {
    flash('error', 'Task not found.');
    redirect('index.php');
}

Task::delete($id, $userId);
flash('success', 'Task deleted.');
redirect('index.php');
