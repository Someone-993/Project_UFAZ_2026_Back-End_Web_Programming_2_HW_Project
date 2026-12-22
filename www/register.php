<?php
declare(strict_types=1);

$allowGuest = true;
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$values = [
    'username' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $values['username'] = trim((string) ($_POST['username'] ?? ''));
    $values['email'] = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($values['username'] === '' || !preg_match('/^[A-Za-z0-9_]{3,50}$/', $values['username'])) {
        $errors['username'] = 'Use 3 to 50 letters, numbers, or underscores.';
    } elseif (User::usernameExists($values['username'])) {
        $errors['username'] = 'This username is already taken.';
    }

    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    } elseif (User::emailExists($values['email'])) {
        $errors['email'] = 'This email is already registered.';
    }

    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    if (!$errors) {
        $userId = User::register($values['username'], $values['email'], $password);
        $user = User::find($userId);
        login_user([
            'idUser' => $userId,
            'username' => $user?->username ?? $values['username'],
        ]);
        flash('success', 'Account created. Your task list is empty and private.');
        redirect('index.php');
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
  <h1>Create account</h1>
  <p class="lede">New accounts start with default categories and an empty task list.</p>
  <form class="stack-form" method="post" action="register.php" novalidate>
    <?= csrf_field() ?>
    <label>
      Username
      <input type="text" name="username" maxlength="50" value="<?= e($values['username']) ?>" required autocomplete="username">
      <?php if (!empty($errors['username'])): ?><span class="error"><?= e($errors['username']) ?></span><?php endif; ?>
    </label>
    <label>
      Email
      <input type="email" name="email" maxlength="100" value="<?= e($values['email']) ?>" required autocomplete="email">
      <?php if (!empty($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    </label>
    <label>
      Password
      <input type="password" name="password" required autocomplete="new-password">
      <?php if (!empty($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
    </label>
    <label>
      Confirm password
      <input type="password" name="password_confirm" required autocomplete="new-password">
      <?php if (!empty($errors['password_confirm'])): ?><span class="error"><?= e($errors['password_confirm']) ?></span><?php endif; ?>
    </label>
    <button class="button" type="submit">Register</button>
  </form>
  <p class="muted">Already registered? <a href="login.php">Log in</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
