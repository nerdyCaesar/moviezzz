<!-- Opens the database connection and checks the four tables and required roles and shows whether the base website is ready or not -->


<?php


declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

$ready = false;
$roles = [];

// try-catch block to handle any exceptions that may occur during the database connection and query execution
try {

    $pdo = require __DIR__ . '/../app/db.php';

    $roles = $pdo
        ->query('SELECT role_id, role_type FROM roles ORDER BY role_id')
        ->fetchAll();
    
    // Confirm that the other authentication tables are accessible.
    $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $pdo->query('SELECT COUNT(*) FROM credentials')->fetchColumn();

    $roleNames = array_column($roles, 'role_type');

    if (
        !in_array('member', $roleNames, true) ||
        !in_array('admin', $roleNames, true)
    ) {
        throw new RuntimeException('Required roles are missing.');
    }

    $ready = true;
} catch (Throwable $error) {
    http_response_code(503);
    error_log('Moviezzz baseline: ' . $error->getMessage());
}

// Escape safely displays text retrieved from the database
function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Moviezzz</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <h1>Moviezzz</h1>
        <p>Discover movies, share reviews, and save your favorites.</p>

        <section class="panel">
            <h2>Project baseline</h2>

            <?php if ($ready): ?>
                <p class="success">
                    Database connected. Authentication tables and roles are ready.
                </p>

                <h3>Available roles</h3>
                <ul>
                    <?php foreach ($roles as $role): ?>
                        <li><?= escape($role['role_type']) ?></li>
                    <?php endforeach; ?>
                </ul>

                <p>Next milestone: registration, login, and logout.</p>
            <?php else: ?>
                <p class="error">The baseline setup is incomplete.</p>
                <p>
                    Check that MySQL is running, config.local.php is correct,
                    and both authentication SQL files were imported.
                </p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

