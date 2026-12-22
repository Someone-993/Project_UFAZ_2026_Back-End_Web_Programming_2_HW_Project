<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

csrf_verify();

$id = (int) ($_POST['id'] ?? 0);
$statusId = (int) ($_POST['status_id'] ?? 0);
$userId = current_user_id();

if ($id < 1 || !Task::find($id, $userId) || !Status::find($statusId)) {
    flash('error', 'Unable to update that status.');
    redirect('index.php');
}

Task::updateStatus($id, $userId, $statusId);
flash('success', 'Task status updated.');
redirect('index.php');
