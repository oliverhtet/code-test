<?php

require_once __DIR__ . '/../models/User.php';

$userModel = new User();

$username = 'testuser';
$password = 'TestPass123';
$role = 'User';

$existingUser = $userModel->getByUsername($username);
if ($existingUser) {
    echo "User '$username' already exists.\n";
} else {
    $created = $userModel->create($username, $password, $role);
    if ($created) {
        echo "User '$username' created successfully.\n";
    } else {
        echo "Failed to create user '$username'.\n";
    }
}
?>
