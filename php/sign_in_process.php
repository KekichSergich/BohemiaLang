<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: ../pages/sign_in.php");
    exit;
}

// The form must come from our page and be sent only once (one-time CSRF token)
if (!check_csrf()) {
    set_form_state("sign_in", ["form" => CSRF_ERROR], ["login" => $_POST["login"] ?? ""]);
    header("Location: ../pages/sign_in.php");
    exit;
}

// get login and password from the form
$login = $_POST["login"];
$password = $_POST["password"];  
$users = listUsers();

/**
 * Searches for a user in the given list by matching the login.
 *
 * @param string $login The login to search for.
 * @param array $users The array containing user data.
 *
 * @return array|null Returns the user data if found, or null if not found.
 */
function findUserByLogin($login, $users) {
    foreach ($users as $user) {
        if ($user["login"] === $login) {
            return $user;
        }
    }
    return null;
}

if ($login === "" && $password === ""){
    set_form_state("sign_in", ["form" => "Please, eneter your login and password"], ["login" => $login]);
    header("Location: ../pages/sign_in.php");
    exit;
}

// function which is searching the user with the same login in list of users
$user = findUserByLogin($login, $users);

// if user and his pass is ok, then 
if ($user && password_verify($password, $user["password"])) {
    $id = $user["id"];
    log_in_user($id);
    header("location: ../pages/index.php");
    exit;
} else { 
    set_form_state("sign_in", ["form" => "Incorrect login or password"], ["login" => $login]);
    header("Location: ../pages/sign_in.php");
    exit;
}
