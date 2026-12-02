<?php
require __DIR__ . '/../app/bootstrap.php';

// Only administrators can access this page.
$admin = require_admin();

page_start('Administrator Dashboard');
?>

<p>Welcome, <?= e($admin['username']) ?>!</p>

<h2>Admin Dashboard</h2>

<p>You are logged in with administrator privileges.</p>

<section class="grid">
    <article>
        <h2>Manage Movies</h2>
        <p>Add, edit, or remove movies from the Moviezzz catalog.</p>
    </article>

    <article>
        <h2>Manage Users</h2>
        <p>View and manage registered Moviezzz accounts.</p>
    </article>

    <article>
        <h2>Manage Reviews</h2>
        <p>Review and moderate content submitted by members.</p>
    </article>
</section>

<?php page_end(); ?>
