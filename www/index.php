<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$filters = request_filters($_GET, 'dashboard_filters');
$tasks = Task::search($userId, $filters);
$stats = Task::statistics($userId, $filters);
$statuses = Status::all();
$priorities = Priority::all();
$categories = Category::allForUser($userId);
$folders = Folder::allForUser($userId);
$tags = Tag::allForUser($userId);
$pageTitle = 'Dashboard';

require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="lede">All task data is loaded from MySQL. Use the filters to rebuild the list with SQL.</p>
  </div>
  <a class="button" href="task.php">Add task</a>
</section>

<section class="kpi-grid" aria-label="Task indicators">
  <article class="kpi"><p>Total</p><strong><?= (int) $stats['total'] ?></strong></article>
  <article class="kpi"><p>Completed</p><strong><?= (int) $stats['completed'] ?></strong></article>
  <article class="kpi"><p>Overdue</p><strong><?= (int) $stats['overdue'] ?></strong></article>
  <article class="kpi"><p>Due in 7 days</p><strong><?= (int) $stats['upcoming'] ?></strong></article>
  <article class="kpi"><p>Completion</p><strong><?= e((string) $stats['completionRate']) ?>%</strong></article>
</section>

<section class="status-counts" aria-label="Tasks per status">
  <?php foreach ($stats['byStatus'] as $row): ?>
    <p><span><?= e($row['label']) ?></span> <strong><?= (int) $row['total'] ?></strong></p>
  <?php endforeach; ?>
</section>

<form class="filters" method="get" action="index.php">
  <label>
    Search
    <input type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Title or description">
  </label>
  <label>
    Status
    <select name="status">
      <option value="all">All statuses</option>
      <?php foreach ($statuses as $status): ?>
        <option value="<?= $status->id ?>"<?= selected($filters['status'] ?? 'all', $status->id) ?>><?= e($status->name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Priority
    <select name="priority">
      <option value="all">All priorities</option>
      <?php foreach ($priorities as $priority): ?>
        <option value="<?= $priority->id ?>"<?= selected($filters['priority'] ?? 'all', $priority->id) ?>><?= e($priority->name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Category
    <select name="category">
      <option value="all">All categories</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= $category->id ?>"<?= selected($filters['category'] ?? 'all', $category->id) ?>><?= e($category->name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Folder
    <select name="folder">
      <option value="all">All folders</option>
      <?php foreach ($folders as $folder): ?>
        <option value="<?= $folder->id ?>"<?= selected($filters['folder'] ?? 'all', $folder->id) ?>><?= e($folder->name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Tag
    <select name="tag">
      <option value="all">All tags</option>
      <?php foreach ($tags as $tag): ?>
        <option value="<?= $tag->id ?>"<?= selected($filters['tag'] ?? 'all', $tag->id) ?>><?= e($tag->name) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Sort
    <select name="sort">
      <option value="due"<?= selected($filters['sort'] ?? 'due', 'due') ?>>Due date</option>
      <option value="priority"<?= selected($filters['sort'] ?? '', 'priority') ?>>Priority</option>
      <option value="status"<?= selected($filters['sort'] ?? '', 'status') ?>>Status</option>
      <option value="title"<?= selected($filters['sort'] ?? '', 'title') ?>>Title</option>
      <option value="created"<?= selected($filters['sort'] ?? '', 'created') ?>>Created</option>
      <option value="updated"<?= selected($filters['sort'] ?? '', 'updated') ?>>Updated</option>
    </select>
  </label>
  <label class="checkbox">
    <input type="checkbox" name="archived" value="1"<?= (($filters['archived'] ?? '') === '1') ? ' checked' : '' ?>>
    Show archived
  </label>
  <div class="filter-actions">
    <button class="button" type="submit">Apply filters</button>
    <a class="button button-ghost" href="index.php?q=&status=all&priority=all&category=all&folder=all&tag=all&sort=due">Reset</a>
    <a class="button button-ghost" href="export.php?<?= e(query_string($filters)) ?>">Export CSV</a>
  </div>
</form>

<section class="table-wrap" aria-labelledby="summary-title">
  <div class="section-head">
    <h2 id="summary-title">Task summary</h2>
    <p><?= count($tasks) ?> task<?= count($tasks) === 1 ? '' : 's' ?></p>
  </div>
  <?php if (!$tasks): ?>
    <p class="empty">No tasks match the current SQL filters.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th scope="col">Task</th>
          <th scope="col">Category</th>
          <th scope="col">Priority</th>
          <th scope="col">Status</th>
          <th scope="col">Due</th>
          <th scope="col">Tags</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tasks as $task): ?>
          <tr class="<?= is_overdue($task) ? 'is-overdue' : '' ?>">
            <td>
              <strong><?= e($task->title) ?></strong>
              <?php if ($task->description): ?>
                <p class="muted"><?= e($task->description) ?></p>
              <?php endif; ?>
              <p class="meta">
                <?= e($task->folderName ?: 'No folder') ?>
                · updated <?= e(format_datetime($task->updatedAt)) ?>
                <?php if (is_overdue($task)): ?> · overdue<?php endif; ?>
              </p>
            </td>
            <td><?= e($task->categoryName) ?></td>
            <td><span class="badge <?= e(slug_class($task->priorityName)) ?>"><?= e($task->priorityName) ?></span></td>
            <td>
              <form class="status-form" method="post" action="task-status.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $task->id ?>">
                <label class="visually-hidden" for="status-<?= $task->id ?>">Status for <?= e($task->title) ?></label>
                <select id="status-<?= $task->id ?>" name="status_id">
                  <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status->id ?>"<?= selected($task->statusId, $status->id) ?>><?= e($status->name) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="button button-small" type="submit">Update</button>
              </form>
            </td>
            <td><?= e(format_datetime($task->dueDate)) ?></td>
            <td>
              <?php if ($task->tags): ?>
                <div class="tags">
                  <?php foreach ($task->tags as $tag): ?>
                    <span class="tag"><?= e($tag->name) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <a href="task.php?id=<?= $task->id ?>">Edit</a>
              <form method="post" action="task-delete.php" onsubmit="return confirm('Delete this task?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $task->id ?>">
                <button class="link-button" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
