<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('catalog.php');
}

csrf_verify();

$userId = current_user_id();
$action = (string) ($_POST['action'] ?? '');
$id = (int) ($_POST['id'] ?? 0);

try {
    switch ($action) {
        case 'add-category':
            [$name, $errors] = Validator::label((string) ($_POST['name'] ?? ''), 80, 'name');
            if ($errors) {
                throw new RuntimeException($errors['name']);
            }
            Category::create($name, $userId);
            flash('success', 'Category added.');
            break;
        case 'delete-category':
            if (!Category::findForUser($id, $userId)) {
                throw new RuntimeException('Category not found.');
            }
            if (Category::taskCount($id, $userId) > 0) {
                throw new RuntimeException('Move or delete the tasks in this category first.');
            }
            Category::delete($id, $userId);
            flash('success', 'Category deleted.');
            break;
        case 'add-folder':
            [$name, $errors] = Validator::label((string) ($_POST['name'] ?? ''), 100, 'name');
            if ($errors) {
                throw new RuntimeException($errors['name']);
            }
            Folder::create($name, $userId);
            flash('success', 'Folder added.');
            break;
        case 'delete-folder':
            Folder::delete($id, $userId);
            flash('success', 'Folder deleted.');
            break;
        case 'add-tag':
            [$name, $errors] = Validator::label((string) ($_POST['name'] ?? ''), 50, 'name');
            if ($errors) {
                throw new RuntimeException($errors['name']);
            }
            Tag::create($name, $userId);
            flash('success', 'Tag added.');
            break;
        case 'delete-tag':
            if (!Tag::findForUser($id, $userId)) {
                throw new RuntimeException('Tag not found.');
            }
            Tag::delete($id, $userId);
            flash('success', 'Tag deleted.');
            break;
        default:
            throw new RuntimeException('Unknown catalog action.');
    }
} catch (Throwable $e) {
    flash('error', $e->getMessage() !== '' ? $e->getMessage() : 'Unable to update the catalog.');
}

redirect('catalog.php');
