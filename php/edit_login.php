<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can change the login
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/index.php");
    exit;
}

$new_login = $_POST["login"] ?? "";

// Validate login length
if (strlen($new_login) < 4 || strlen($new_login) > 20) {
    die("Login must be 4-20 characters long");
}

$me = current_user();
$users = listUsers();

// The login must not belong to another user
foreach ($users as $user) {
    if ($user["login"] === $new_login && $user["id"] !== $me["id"]) {
        die("This login is already taken");
    }
}

// Change the login of the current user only
$i = findUserIndex($users, $me["id"]);
$users[$i]["login"] = $new_login;
saveUsers($users);

header("Location: ../pages/index.php");
exit;