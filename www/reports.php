<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$userId = current_user_id();
$filters = request_filters($_GET, 'report_filters');
$stats = Task::statistics($userId, $filters);
$statuses = Status::all();
$priorities = Priority::all();
$categories = Category::allForUser($userId);
$pageTitle = 'Reports';
$chartData = [
    'status' => $stats['byStatus'],
    'priority' => $stats['byPriority'],
    'category' => $stats['byCategory'],
    'month' => $stats['byMonth'],
    'completionRate' => $stats['completionRate'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div>
    <h1>Reports</h1>
    <p class="lede">Counts and chart datasets are calculated with SQL aggregation. Chart.js only draws the result.</p>
  </div>
</section>

<form class="filters" method="get" action="reports.php">
  <label>
    From
    <input type="date" name="from" value="<?= e($filters['from'] ?? '') ?>">
  </label>
  <label>
    To
    <input type="date" name="to" value="<?= e($filters['to'] ?? '') ?>">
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
  <div class="filter-actions">
    <button class="button" type="submit">Apply filters</button>
    <a class="button button-ghost" href="reports.php?from=&to=&category=all&status=all&priority=all">Reset</a>
  </div>
</form>

<section class="kpi-grid" aria-label="Filtered statistics">
  <article class="kpi"><p>Tasks in range</p><strong><?= (int) $stats['total'] ?></strong></article>
  <article class="kpi"><p>Completed</p><strong><?= (int) $stats['completed'] ?></strong></article>
  <article class="kpi"><p>Completion rate</p><strong><?= e((string) $stats['completionRate']) ?>%</strong></article>
  <article class="kpi"><p>Overdue</p><strong><?= (int) $stats['overdue'] ?></strong></article>
</section>

<section class="chart-grid">
  <article class="panel">
    <h2>Tasks by status</h2>
    <canvas id="chart-status" aria-label="Tasks by status"></canvas>
  </article>
  <article class="panel">
    <h2>Tasks by priority</h2>
    <canvas id="chart-priority" aria-label="Tasks by priority"></canvas>
  </article>
  <article class="panel">
    <h2>Tasks by category</h2>
    <canvas id="chart-category" aria-label="Tasks by category"></canvas>
  </article>
  <article class="panel">
    <h2>Monthly productivity</h2>
    <canvas id="chart-month" aria-label="Completed tasks by month"></canvas>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
