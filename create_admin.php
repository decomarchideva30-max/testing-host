<?php
require_once 'config/config.php';
$username = 'admin';
$password = 'admin123';
$role = 'admin';
$stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $mysqli->prepare('INSERT INTO users (username,password,role) VALUES (?,?,?)');
    $ins->bind_param('sss', $username, $hash, $role);
    if ($ins->execute()) {
        echo "Admin user created: {$username} / {$password} (please change password).";
    } else {
        echo 'Failed to create admin: ' . $mysqli->error;
    }
} else {
    echo 'Admin user already exists.';
}
?>