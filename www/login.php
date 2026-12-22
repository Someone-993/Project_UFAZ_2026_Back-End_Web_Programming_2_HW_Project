<?php
declare(strict_types=1);

$allowGuest = true;
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
        $errors['form'] = 'Enter your username or email and password.';
    } else {
        $user = User::findByLogin($login);
        if (!$user || !password_verify($password, (string) $user['password'])) {
            $errors['form'] = 'Invalid login or password.';
        } else {
            login_user($user);
            flash('success', 'Welcome back, ' . $user['username'] . '.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
  <h1>Log in</h1>
  <p class="lede">Each account has its own tasks, folders, categories, and tags.</p>
  <?php if (!empty($errors['form'])): ?>
    <p class="error"><?= e($errors['form']) ?></p>
  <?php endif; ?>
  <form class="stack-form" method="post" action="login.php">
    <?= csrf_field() ?>
    <label>
      Username or email
      <input type="text" name="login" value="<?= e($login) ?>" required autocomplete="username">
    </label>
    <label>
      Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="button" type="submit">Log in</button>
  </form>
  <p class="muted">No account yet? <a href="register.php">Create one</a>.</p>
  <p class="muted">Demo account: <strong>student</strong> / <strong>student123</strong></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
