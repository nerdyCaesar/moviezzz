<?php
require __DIR__ . '/../app/bootstrap.php';

$error = '';

// If already logged in, send the user to the correct page.
$user = current_user();

if ($user) {
    if (strtolower($user['role_type']) === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

// Process login form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $username = input($_POST, 'username');
    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $account = query(
            'SELECT u.user_id, c.username, c.password_salted, r.role_type
             FROM credentials c
             JOIN users u ON u.user_id = c.user_id
             JOIN roles r ON r.role_id = u.role_id
             WHERE c.username = ?',
            [$username]
        )->fetch();

        if ($account && password_verify($password, $account['password_salted'])) {
            // Start a new session after successful login.
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$account['user_id'];
            $_SESSION['username'] = $account['username'];

            unset($_SESSION['csrf']);

            // Redirect based on the account's database role.
            if (strtolower($account['role_type']) === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Incorrect username or password.';
        }
    }
}

page_start('Log in');
?>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" class="stack">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

    <label>
        Username
        <input
            name="username"
            required
            maxlength="255"
            value="<?= e(input($_POST, 'username')) ?>"
            autocomplete="username"
        >
    </label>

    <label>
        Password
        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
        >
    </label>

    <button type="submit">Log in</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a>.</p>

<?php page_end(); ?>
