
<?php
require_once __DIR__ . '/../includes/functions.php';

$error = '';

/*
 * CSEH-BCP Authentication Portal
 */

// Developer Note:
// Default administrative username: CSEH-BCP-admin
// TODO: Remove this comment before production deployment.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $error = 'Invalid session. Please refresh and try again.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please enter your username and password.';
        } else {

            $stmt = db()->prepare(
                "SELECT id, username, password_hash, role
                 FROM users
                 WHERE username = :username
                 LIMIT 1"
            );

            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify(
                $password,
                $user['password_hash']
            )) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                $log = db()->prepare(
                    "INSERT INTO audit_logs (username, action)
                     VALUES (?, ?)"
                );

                $log->execute([
                    $user['username'],
                    'Successful authentication'
                ]);

                redirect('/dashboard/index.php');

            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Portal | CSEH-BCP</title>

    <link rel="stylesheet"
          href="<?= APP_BASE_PATH ?>/assets/css/style.css">
</head>

<body class="login-body">

<div class="login-wrapper">

    <div class="login-brand">
        <div class="brand-mark">C</div>

        <h2>CSEH-BCP</h2>
        <p>Employee Management Portal</p>
    </div>

    <div class="login-card">

        <div class="login-heading">
            <h1>Welcome Back</h1>
            <p>Sign in to access your corporate account.</p>
        </div>

        <?php if ($error): ?>
            <div class="login-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?= APP_BASE_PATH ?>/auth/login.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Sign In
            </button>

        </form>

        <div class="login-footer">
            Authorized personnel only.
            <br>
            CSEH-BCP Corporate Services
        </div>

    </div>

    <div class="login-bottom">
        © <?= date('Y') ?> CSEH-BCP
    </div>

</div>

</body>
</html>
