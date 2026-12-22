<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

csrf_verify();

$userId = current_user_id();
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
[$data, $errors] = Validator::task($_POST, $userId);

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $_POST;
    flash('error', 'Please correct the highlighted fields.');
    redirect($id > 0 ? 'task.php?id=' . $id : 'task.php');
}

if ($id > 0) {
    if (!Task::find($id, $userId)) {
        flash('error', 'Task not found.');
        redirect('index.php');
    }
    Task::update($id, $userId, $data);
    flash('success', 'Task updated.');
} else {
    Task::create($data);
    flash('success', 'Task created.');
}

redirect('index.php');
