<?php
require __DIR__ . '/../app/bootstrap.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $first = input($_POST, 'first_name');
    $last = input($_POST, 'last_name');
    $email = input($_POST, 'email');
    $phone = input($_POST, 'phone');
    $username = input($_POST, 'username');
    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password'] : '';

    // Byte limits are deliberately conservative for UTF-8 text.
    // Passwords retain the ZIP's 12-72 byte policy (bcrypt limit).
    if (
        $first === '' || strlen($first) > 255 ||
        $last === '' || strlen($last) > 255 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 ||
        $phone === '' || strlen($phone) > 255 ||
        !preg_match('/^[A-Za-z0-9_]{3,255}$/D', $username) ||
        strlen($password) < 12 || strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {
        $error = 'Enter first/last name and phone (up to 255 bytes each), a valid email, a 3-255 character username using letters, numbers or underscores, and a password of 12-72 bytes.';
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $role = query(
                "SELECT role_id FROM roles WHERE role_type = 'member' ORDER BY role_id LIMIT 1"
            )->fetchColumn();
            if (!$role) {
                throw new RuntimeException('Member role missing. Import the role seed.');
            }
            query(
                'INSERT INTO contacts (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)',
                [$first, $last, $email, $phone]
            );
            $contactId = (int)$pdo->lastInsertId();
            query(
                'INSERT INTO users (contact_id, role_id) VALUES (?, ?)',
                [$contactId, $role]
            );
            $userId = (int)$pdo->lastInsertId();
            query(
                'INSERT INTO credentials (user_id, username, password_salted) VALUES (?, ?, ?)',
                [$userId, $username, password_hash($password, PASSWORD_DEFAULT)]
            );
            $pdo->commit();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            unset($_SESSION['csrf']);
            header('Location: index.php');
            exit;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $duplicate = $ex instanceof PDOException
                && (int)($ex->errorInfo[1] ?? 0) === 1062;
            $error = $duplicate
                ? 'That username is already registered.'
                : 'Registration failed. Check the authentication tables and member role.';
            error_log('Moviezzz registration failed. Code: ' . $ex->getCode());
        }
    }
}
page_start('Create your account');
?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="stack">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <label>First name<input name="first_name" required maxlength="255" value="<?= e(input($_POST, 'first_name')) ?>" autocomplete="given-name"></label>
    <label>Last name<input name="last_name" required maxlength="255" value="<?= e(input($_POST, 'last_name')) ?>" autocomplete="family-name"></label>
    <label>Email<input type="email" name="email" required maxlength="255" value="<?= e(input($_POST, 'email')) ?>" autocomplete="email"></label>
    <label>Phone<input type="tel" name="phone" required maxlength="255" value="<?= e(input($_POST, 'phone')) ?>" autocomplete="tel"></label>
    <label>Username<input name="username" pattern="[A-Za-z0-9_]{3,255}" required maxlength="255" value="<?= e(input($_POST, 'username')) ?>" autocomplete="username"></label>
    <label>Password<input type="password" name="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
    <p class="muted">Use 12-72 bytes for your password; non-ASCII characters can use multiple bytes.</p>
    <button>Create account</button>
</form>
<?php page_end(); ?>
