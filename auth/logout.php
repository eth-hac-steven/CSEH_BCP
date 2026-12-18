
<?php

require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    $stmt = db()->prepare(
        "INSERT INTO audit_logs (username, action)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $_SESSION['username'],
        'User logged out'
    ]);
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: ' . APP_BASE_PATH . '/auth/login.php');
exit;
