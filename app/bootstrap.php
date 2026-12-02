<?php
declare(strict_types=1);
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
header('Content-Type: text/html; charset=UTF-8');

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    try {
        $pdo = require __DIR__ . '/db.php';
    } catch (Throwable $ex) {
        error_log('Moviezzz database setup failed: ' . $ex->getMessage());
        http_response_code(503);
        exit('Database connection failed. Check app/config.local.php and the running database server.');
    }
    return $pdo;
}
function query(string $sql, array $params = []): PDOStatement {
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s;
}
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(): void {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals(csrf(), $_POST['csrf'])) {
        http_response_code(403); exit('Invalid form token. Reload the page and try again.');
    }
}
function current_user(): ?array {
    // The professor's ERD allows multiple credentials for one user.
    // Keep the exact credential used to log in, not an arbitrary username.
    if (empty($_SESSION['user_id']) || empty($_SESSION['username']) || !is_string($_SESSION['username'])) {
        unset($_SESSION['user_id'], $_SESSION['username']);
        return null;
    }
    $u = query(
        'SELECT u.user_id, c.username, r.role_type
         FROM users u
         JOIN credentials c ON c.user_id = u.user_id
         JOIN roles r ON r.role_id = u.role_id
         WHERE u.user_id = ? AND c.username = ?',
        [$_SESSION['user_id'], $_SESSION['username']]
    )->fetch();
    if (!$u) {
        unset($_SESSION['user_id'], $_SESSION['username']);
        return null;
    }
    return $u;
}
function require_user(): array {
    $u = current_user();
    if (!$u) { header('Location: login.php'); exit; }
    return $u;
}
function require_admin(): array {
    $user = current_user();

    if (!$user) {
        header('Location: login.php');
        exit;
    }

    if (strtolower($user['role_type']) !== 'admin') {
        http_response_code(403);
        exit('Access denied. Administrator privileges are required.');
    }

    return $user;
}
function input(array $source, string $key): string {
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
}
function page_start(string $title): void {
    $user = current_user();

    echo '<!doctype html>
    <html lang="en">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>' . e($title) . ' · Moviezzz</title>

    <script>
        // Apply the saved theme before the page displays.
        (function () {
            try {
                const savedTheme = localStorage.getItem("moviezzz-theme");
                const theme = savedTheme ||
                    (window.matchMedia("(prefers-color-scheme: dark)").matches
                        ? "dark" : "light");

                document.documentElement.setAttribute("data-theme", theme);
            } catch (error) {
                document.documentElement.setAttribute("data-theme", "light");
            }
        })();
    </script>

    <link rel="stylesheet" href="assets/styles.css">
    <script src="assets/ui.js" defer></script>

    <body>
    <header>
        <a class="brand" href="index.php">MOVIEZZZ</a>
        <nav>
            <a href="index.php">Movies</a>
            <button type="button" id="theme-toggle" aria-pressed="false">
                Dark mode
            </button>';

    if ($user) {
        echo '<a href="index.php?favorites=1">Favorites</a>
            <span>' . e($user['username']) . '</span>
            <form class="inline" method="post" action="logout.php">
                <input type="hidden" name="csrf" value="' . e(csrf()) . '">
                <button>Log out</button>
            </form>';
    } else {
        echo '<a href="login.php">Log in</a>
            <a href="register.php">Register</a>';
    }

    echo '</nav>
    </header>
    <main>
        <h1>' . e($title) . '</h1>';
}
function page_end(): void {
    echo '</main><footer>Team N · Database starter · Sample catalog is fictional</footer></body></html>';
}
