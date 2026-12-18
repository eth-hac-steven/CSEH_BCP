
<?php

require_once dirname(__FILE__) . '/database.php';

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect($path)
{
    header('Location: ' . APP_BASE_PATH . $path);
    exit;
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('/auth/login.php');
    }
}

function current_user()
{
    if (!is_logged_in()) {
        return null;
    }

    return array(
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role']
    );
}

function csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {

        if (!function_exists('openssl_random_pseudo_bytes')) {
            die('OpenSSL extension required for secure CSRF tokens.');
        }

        $strong = false;

        $token = openssl_random_pseudo_bytes(
            32,
            $strong
        );

        if ($token === false || !$strong) {
            die('Secure random generation unavailable.');
        }

        $_SESSION['csrf_token'] = bin2hex($token);
    }

    return $_SESSION['csrf_token'];
}


function verify_csrf()
{
    if (!isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token'])) {
        return false;
    }

    $submitted = $_POST['csrf_token'];
    $stored = $_SESSION['csrf_token'];

    if (strlen($submitted) != strlen($stored)) {
        return false;
    }

    $result = 0;

    for ($i = 0; $i < strlen($stored); $i++) {
        $result |= ord($submitted[$i]) ^ ord($stored[$i]);
    }

    return $result === 0;
}
