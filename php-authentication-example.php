<?php
/**
 * NOVA AERO AI — Administrator authentication example
 *
 * Demonstrates a PHP login flow using the application's shared helpers:
 * database access (db), CSRF validation (csrf_check/csrf_token),
 * HTML escaping (e), session handling, and redirect routing.
 *
 * Dependencies: ../includes/functions.php must provide those helpers and
 * the admins table must contain id, username, password_hash and is_active.
 */

require_once __DIR__ . '/../includes/functions.php';

if (logged_in()) {
    redirect('admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    try {
        $query = db()->prepare(
            'SELECT id, username, password_hash
             FROM admins
             WHERE username = ? AND is_active = 1
             LIMIT 1'
        );
        $query->execute([trim($_POST['username'] ?? '')]);
        $admin = $query->fetch();

        if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
            // Rotate the session ID after successful authentication.
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];

            redirect('admin/index.php');
        }

        // Keep the response generic to avoid revealing which field was incorrect.
        $error = 'Invalid username or password.';
    } catch (Throwable $exception) {
        // Do not expose exception details or database credentials to visitors.
        $error = 'Database is not configured. Please check the application setup.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration | NOVA AERO AI</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">
    <form class="login-card" method="post">
        <img src="../assets/img/nova-logo.webp" alt="NOVA AERO AI">
        <span class="eyebrow">SECURE ADMINISTRATION</span>
        <h1>Sign In</h1>

        <?php if ($error): ?>
            <div class="flash error"><?= e($error) ?></div>
        <?php endif; ?>

        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label>
            Username
            <input name="username" required autocomplete="username">
        </label>

        <label>
            Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>

        <button class="btn btn-gold" type="submit">Sign In →</button>
        <a href="../index.php">← Back to Website</a>
    </form>
</body>
</html>
