<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$task = $id > 0 ? Task::find($id, $userId) : null;
if ($id > 0 && !$task) {
    flash('error', 'Task not found.');
    redirect('index.php');
}

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$values = [
    'title' => $old['title'] ?? ($task->title ?? ''),
    'description' => $old['description'] ?? ($task->description ?? ''),
    'category_id' => $old['category_id'] ?? ($task->categoryId ?? ''),
    'priority_id' => $old['priority_id'] ?? ($task->priorityId ?? ''),
    'status_id' => $old['status_id'] ?? ($task->statusId ?? (Status::idByName('Pending') ?? 1)),
    'folder_id' => $old['folder_id'] ?? ($task->folderId ?? ''),
    'due_date' => $old['due_date'] ?? datetime_local_value($task->dueDate ?? null),
    'tag_ids' => $old['tag_ids'] ?? array_map(static fn(Tag $tag): int => $tag->id, $task->tags ?? []),
    'new_tags' => $old['new_tags'] ?? '',
];

$categories = Category::allForUser($userId);
$priorities = Priority::all();
$statuses = Status::all();
$folders = Folder::allForUser($userId);
$tags = Tag::allForUser($userId);
$pageTitle = $task ? 'Edit task' : 'New task';

require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div>
    <h1><?= e($pageTitle) ?></h1>
    <p class="lede">Title, category, priority, and status are required. Description and due date are optional.</p>
  </div>
</section>

<form class="stack-form" method="post" action="task-save.php" novalidate>
  <?= csrf_field() ?>
  <?php if ($task): ?>
    <input type="hidden" name="id" value="<?= $task->id ?>">
  <?php endif; ?>

  <label>
    Title
    <input type="text" name="title" maxlength="120" required value="<?= e((string) $values['title']) ?>">
    <?php if (!empty($errors['title'])): ?><span class="error"><?= e($errors['title']) ?></span><?php endif; ?>
  </label>

  <label>
    Description
    <textarea name="description" maxlength="500" rows="4"><?= e((string) $values['description']) ?></textarea>
    <?php if (!empty($errors['description'])): ?><span class="error"><?= e($errors['description']) ?></span><?php endif; ?>
  </label>

  <div class="form-grid">
    <label>
      Category
      <select name="category_id" required>
        <option value="">Choose a category</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= $category->id ?>"<?= selected($values['category_id'], $category->id) ?>><?= e($category->name) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['category_id'])): ?><span class="error"><?= e($errors['category_id']) ?></span><?php endif; ?>
    </label>
    <label>
      Priority
      <select name="priority_id" required>
        <option value="">Choose a priority</option>
        <?php foreach ($priorities as $priority): ?>
          <option value="<?= $priority->id ?>"<?= selected($values['priority_id'], $priority->id) ?>><?= e($priority->name) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['priority_id'])): ?><span class="error"><?= e($errors['priority_id']) ?></span><?php endif; ?>
    </label>
    <label>
      Status
      <select name="status_id" required>
        <?php foreach ($statuses as $status): ?>
          <option value="<?= $status->id ?>"<?= selected($values['status_id'], $status->id) ?>><?= e($status->name) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['status_id'])): ?><span class="error"><?= e($errors['status_id']) ?></span><?php endif; ?>
    </label>
    <label>
      Folder
      <select name="folder_id">
        <option value="">No folder</option>
        <?php foreach ($folders as $folder): ?>
          <option value="<?= $folder->id ?>"<?= selected($values['folder_id'], $folder->id) ?>><?= e($folder->name) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($errors['folder_id'])): ?><span class="error"><?= e($errors['folder_id']) ?></span><?php endif; ?>
    </label>
    <label>
      Due date
      <input type="datetime-local" name="due_date" value="<?= e((string) $values['due_date']) ?>">
      <?php if (!empty($errors['due_date'])): ?><span class="error"><?= e($errors['due_date']) ?></span><?php endif; ?>
    </label>
  </div>

  <fieldset>
    <legend>Tags</legend>
    <p class="muted">A task can have several tags, and a tag can belong to several tasks.</p>
    <div class="tag-picker">
      <?php foreach ($tags as $tag): ?>
        <label class="checkbox">
          <input type="checkbox" name="tag_ids[]" value="<?= $tag->id ?>"<?= in_array($tag->id, array_map('intval', (array) $values['tag_ids']), true) ? ' checked' : '' ?>>
          <?= e($tag->name) ?>
        </label>
      <?php endforeach; ?>
    </div>
    <label>
      Add new tags
      <input type="text" name="new_tags" value="<?= e((string) $values['new_tags']) ?>" placeholder="Comma-separated, for example Lab, Revision">
      <?php if (!empty($errors['new_tags'])): ?><span class="error"><?= e($errors['new_tags']) ?></span><?php endif; ?>
    </label>
  </fieldset>

  <div class="filter-actions">
    <button class="button" type="submit"><?= $task ? 'Save changes' : 'Create task' ?></button>
    <a class="button button-ghost" href="index.php">Cancel</a>
  </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
