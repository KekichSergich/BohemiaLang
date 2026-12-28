<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can change the password
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/index.php");
    exit;
}

// Where to go back: only one of our pages that have the Edit window
$allowed_pages = ["index.php", "programs.php", "cvut_program.php", "users.php", "applications.php"];
$return_to = $_POST["return_to"] ?? "index.php";
if (!in_array($return_to, $allowed_pages, true)) {
    $return_to = "index.php";
}

// The form must come from our page and be sent only once (one-time CSRF token)
if (!check_csrf()) {
    set_form_state("edit_password", ["new_pass" => CSRF_ERROR], []);
    header("Location: ../pages/" . $return_to);
    exit;
}

$new_password = $_POST["new_pass"] ?? "";

// Validate password length
if (strlen($new_password) < 4 || strlen($new_password) > 20) {
    set_form_state("edit_password", ["new_pass" => "Password must be 4-20 characters long"], []);
    header("Location: ../pages/" . $return_to);
    exit;
}

$me = current_user();
$users = listUsers();

// Change the password of the current user only
$i = findUserIndex($users, $me["id"]);
$users[$i]["password"] = password_hash($new_password, PASSWORD_DEFAULT);
saveUsers($users);

header("Location: ../pages/" . $return_to);
exit;