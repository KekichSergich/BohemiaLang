<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can change the password
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/index.php");
    exit;
}

$new_password = $_POST["new_pass"] ?? "";

// Validate password length
if (strlen($new_password) < 4 || strlen($new_password) > 20) {
    die("Password must be 4-20 characters long");
}

$me = current_user();
$users = listUsers();

// Change the password of the current user only
$i = findUserIndex($users, $me["id"]);
$users[$i]["password"] = password_hash($new_password, PASSWORD_DEFAULT);
saveUsers($users);

header("Location: ../pages/index.php");
exit;