
<?php

// This script must only be executed from the terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

require_once __DIR__ . '/../includes/database.php';

$username = 'CSEH-BCP-admin';
$password = 'mrsteveisthedev';

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
        (username, password_hash, role)
        VALUES (:username, :password_hash, 'admin')
        ON DUPLICATE KEY UPDATE
        password_hash = VALUES(password_hash),
        role = 'admin'";

$stmt = db()->prepare($sql);

$stmt->execute([
    'username' => $username,
    'password_hash' => $hash
]);

echo "CSEH-BCP administrator account created.\n";
