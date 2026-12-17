<?php
require_once __DIR__ . '/auth.php';

// Only a submitted form can create a user
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/sign_up.php");
    exit;
} 

$login = $_POST["login"] ?? "";
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["reppasword"] ?? "";
$avatar = $_FILES["avatar"] ?? null;

/**
 * Create a new user and save them to users.json.
 *
 * @param string $login           User's login (already validated).
 * @param string $password        Plain password; only its hash is stored.
 * @param string $avatar_filename File name of the saved avatar.
 * @param string $id              Unique id of the user.
 * @return void
 */
function addUser($login, $password, $avatar_filename, $id) {
    $users = listUsers();

    $users[] = [
        "login"    => $login,
        "password" => password_hash($password, PASSWORD_DEFAULT),
        "avatar"   => $avatar_filename,
        "id"       => $id,
        "role"     => ROLE_USER
    ];

    saveUsers($users);
}

// Collect all errors: field name => message
$errors = [];

// Login: length and uniqueness
if (strlen($login) < 4 || strlen($login) > 20) {
    $errors["login"] = "Login must be 4-20 characters long";
} else {
    foreach (listUsers() as $user) {
        if ($user["login"] === $login) {
            $errors["login"] = "This login already exists";
            break;
        }
    }
}

// Password: length and confirmation
if (strlen($password) < 4 || strlen($password) > 20) {
    $errors["password"] = "Password must be 4-20 characters long";
}
if ($password !== $confirm_password) {
    $errors["reppasword"] = "Passwords do not match";
}

// Save the avatar
// Avatar: required, uploaded without errors, a real JPG or PNG image
$extension = "";
if ($avatar === null || $avatar["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["avatar"] = "Please choose an avatar";
} elseif ($avatar["error"] !== UPLOAD_ERR_OK) {
    $errors["avatar"] = "The avatar could not be uploaded, try again";
} else {
    $extension = strtolower(pathinfo($avatar["name"], PATHINFO_EXTENSION));
    if (!in_array($extension, ["jpg", "jpeg", "png"], true) || getimagesize($avatar["tmp_name"]) === false) {
        $errors["avatar"] = "Avatar must be a JPG or PNG image";
    }
} 

// Something is wrong: go back to the form with the errors and the entered login
if (!empty($errors)) {
    set_form_state("sign_up", $errors, ["login" => $login]);
    header("Location: ../pages/sign_up.php");
    exit;
}

// Everything is valid: now save the avatar and the user
$id = uniqid();
$avatar_filename = $id . "." . $extension;
move_uploaded_file($avatar["tmp_name"], __DIR__ . '/../data/uploads/' . $avatar_filename);

addUser($login, $password, $avatar_filename, $id);
log_in_user($id);

header("Location: ../pages/index.php");
exit;
