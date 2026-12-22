<?php
declare(strict_types=1);

session_start();

spl_autoload_register(static function (string $class): void {
    $path = dirname(__DIR__) . '/classes/' . $class . '.php';
    if (is_file($path)) {
        require $path;
    }
});

require __DIR__ . '/helpers.php';

$_SESSION['visit_count'] = (int) ($_SESSION['visit_count'] ?? 0) + 1;
$_SESSION['last_page'] = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));

if (empty($allowGuest)) {
    require_login();
}
