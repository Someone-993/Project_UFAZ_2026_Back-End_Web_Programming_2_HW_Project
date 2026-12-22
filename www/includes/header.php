<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? app_config()['app']['name'];
$currentPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$flash = take_flash();
$loggedIn = is_logged_in();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · Task Manager</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <div>
        <p class="eyebrow">PHP · MySQL · PDO</p>
        <a class="brand" href="<?= $loggedIn ? 'index.php' : 'login.php' ?>">Task Manager</a>
      </div>
      <nav class="site-nav" aria-label="Main">
        <?php if ($loggedIn): ?>
          <a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Dashboard</a>
          <a href="task.php" <?= $currentPage === 'task.php' ? 'aria-current="page"' : '' ?>>New task</a>
          <a href="reports.php" <?= $currentPage === 'reports.php' ? 'aria-current="page"' : '' ?>>Reports</a>
          <a href="catalog.php" <?= $currentPage === 'catalog.php' ? 'aria-current="page"' : '' ?>>Catalog</a>
          <a href="print.php">Print</a>
          <span class="nav-user"><?= e(current_username()) ?></span>
          <a href="logout.php">Log out</a>
        <?php else: ?>
          <a href="login.php" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>Log in</a>
          <a href="register.php" <?= $currentPage === 'register.php' ? 'aria-current="page"' : '' ?>>Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main id="main" class="wrap">
    <?php if ($flash): ?>
      <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endif; ?>
