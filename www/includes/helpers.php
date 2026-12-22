<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_config(): array
{
    static $config;
    if ($config === null) {
        $config = require dirname(__DIR__) . '/config/config.php';
    }

    return $config;
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function current_username(): string
{
    return (string) ($_SESSION['username'] ?? '');
}

function is_logged_in(): bool
{
    return current_user_id() > 0;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to manage your tasks.');
        redirect('login.php');
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['idUser'];
    $_SESSION['username'] = (string) $user['username'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if ($token === '' || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Invalid security token. Please go back and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function request_filters(array $source, string $sessionKey): array
{
    $keys = ['q', 'status', 'priority', 'category', 'folder', 'tag', 'from', 'to', 'sort', 'archived'];
    $hasQuery = false;
    foreach ($keys as $key) {
        if (array_key_exists($key, $source)) {
            $hasQuery = true;
            break;
        }
    }

    if ($hasQuery) {
        $filters = [];
        foreach ($keys as $key) {
            $filters[$key] = trim((string) ($source[$key] ?? ''));
        }
        $_SESSION[$sessionKey] = $filters;
        return $filters;
    }

    return $_SESSION[$sessionKey] ?? [
        'q' => '',
        'status' => 'all',
        'priority' => 'all',
        'category' => 'all',
        'folder' => 'all',
        'tag' => 'all',
        'from' => '',
        'to' => '',
        'sort' => 'due',
        'archived' => '',
    ];
}

function format_datetime(?string $value): string
{
    if (!$value) {
        return 'No due date';
    }
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
    if (!$date) {
        return $value;
    }

    return $date->format('j M Y, H:i');
}

function datetime_local_value(?string $value): string
{
    if (!$value) {
        return '';
    }
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);

    return $date ? $date->format('Y-m-d\TH:i') : '';
}

function slug_class(?string $name): string
{
    $name = strtolower((string) $name);
    $name = str_replace(' ', '-', $name);

    return preg_replace('/[^a-z0-9\-]/', '', $name) ?? '';
}

function is_overdue(Task $task): bool
{
    if (!$task->dueDate) {
        return false;
    }
    if (in_array($task->statusName, ['Completed', 'Cancelled', 'Archived'], true)) {
        return false;
    }

    return strtotime($task->dueDate) < time();
}

function selected(string|int|null $current, string|int|null $expected): string
{
    return (string) $current === (string) $expected ? ' selected' : '';
}

function query_string(array $filters): string
{
    return http_build_query(array_filter(
        $filters,
        static fn($value) => $value !== '' && $value !== null
    ));
}
