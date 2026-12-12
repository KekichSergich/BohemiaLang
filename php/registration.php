<?php
require_once __DIR__ . '/auth.php';

// Only a submitted form can create a user
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/sign_up.php");
    exit;
} 

$login = htmlspecialchars($_POST["login"]);
$password = htmlspecialchars($_POST["password"]);
$confirm_password = htmlspecialchars($_POST["reppasword"]);
$id = uniqid();

function addUser($login, $password, $confirm_password, $avatarFilename, $id) {
    // get a list of our users
    $allUsers = listUsers();

    if (strlen($login) < 4) {
        die("Login must be at least 4 characters long");
    }
    if (strlen($password) < 4) {
        die("Password must be at least 4 characters long");
    }
    if ($password != $confirm_password) {
        die("Your passwords are different! Try again!");
    }
    if (!empty($allUsers)) {
        foreach ($allUsers as $user) {
            if ($user['login'] == $login) {
                echo "Login already exist";
                exit;
            }
        } 
    }

    // create new user
    $new_user = [
        "login"          => $login, 
        "password"       => password_hash($password, PASSWORD_DEFAULT), 
        "avatar"         => $avatarFilename,
        "id"             => $id,
        'role'           => ROLE_USER
    ];

    // add new user to the list
    $allUsers[] = $new_user;

    // save list of users after adding new one 
    saveUsers($allUsers);
}

// Save the avatar
$file_folder = '../data/uploads/';
$avatarFilename = "";

if ($_FILES["avatar"]["error"] != UPLOAD_ERR_NO_FILE) {
    $avatarFileExtension = pathinfo(basename($_FILES["avatar"]["name"]), PATHINFO_EXTENSION);

    // validate avatar file extension
    if (!(in_array(strtolower($avatarFileExtension), ["jpg", "jpeg", "png"]))) {
        die("Avatar must be only jpeg, jpg or png");
    }

    $avatarFilename = $id . "." . $avatarFileExtension;
    move_uploaded_file($_FILES["avatar"]["tmp_name"], $file_folder . $avatarFilename);

} 

addUser($login, $password, $confirm_password, $avatarFilename, $id);

// The new user is saved: log them in by id
log_in_user($id);

header("location: ../pages/index.php");
exit; 
