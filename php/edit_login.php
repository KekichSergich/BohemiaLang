<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can change the login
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
    set_form_state("edit_login", ["login" => CSRF_ERROR], []);
    header("Location: ../pages/" . $return_to);
    exit;
}

$new_login = $_POST["login"] ?? "";

// Validate login length
if (strlen($new_login) < 4 || strlen($new_login) > 20) {
    set_form_state("edit_login", ["login" => "Login must be 4-20 characters long"], ["login" => $new_login]);
    header("Location: ../pages/" . $return_to);
    exit;
}

$me = current_user();
$users = listUsers();

// The login must not belong to another user
foreach ($users as $user) {
    if ($user["login"] === $new_login && $user["id"] !== $me["id"]) {
        set_form_state("edit_login", ["login" => "This login is already taken"], ["login" => $new_login]);
        header("Location: ../pages/" . $return_to);
        exit;
    }
}

// Change the login of the current user only
$i = findUserIndex($users, $me["id"]);
$users[$i]["login"] = $new_login;
saveUsers($users);

header("Location: ../pages/" . $return_to);
exit;