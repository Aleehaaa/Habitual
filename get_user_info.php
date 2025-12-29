
<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'name' => $_SESSION['user_name'],
    'email' => $_SESSION['user_email']
]);
?>