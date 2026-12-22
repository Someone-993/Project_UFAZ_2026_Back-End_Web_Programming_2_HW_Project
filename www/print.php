<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$filters = $_SESSION['dashboard_filters'] ?? [];
$tasks = Task::search($userId, $filters);
$stats = Task::statistics($userId, $filters);
$pageTitle = 'Printable summary';

require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div>
    <h1>Printable summary</h1>
    <p class="lede">This view uses the last dashboard filters stored in the PHP session.</p>
  </div>
  <button class="button" type="button" onclick="window.print()">Print</button>
</section>

<section class="kpi-grid">
  <article class="kpi"><p>Total</p><strong><?= (int) $stats['total'] ?></strong></article>
  <article class="kpi"><p>Completed</p><strong><?= (int) $stats['completed'] ?></strong></article>
  <article class="kpi"><p>Completion</p><strong><?= e((string) $stats['completionRate']) ?>%</strong></article>
</section>

<table>
  <thead>
    <tr>
      <th>Task</th>
      <th>Category</th>
      <th>Priority</th>
      <th>Status</th>
      <th>Due</th>
      <th>Tags</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($tasks as $task): ?>
      <tr>
        <td><?= e($task->title) ?></td>
        <td><?= e($task->categoryName) ?></td>
        <td><?= e($task->priorityName) ?></td>
        <td><?= e($task->statusName) ?></td>
        <td><?= e(format_datetime($task->dueDate)) ?></td>
        <td><?= e(implode(', ', array_map(static fn(Tag $tag): string => $tag->name, $task->tags))) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
