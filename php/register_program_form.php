<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can create an application
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/cvut_program.php");
    exit;
}

$me = current_user();

$new_application = [
    "name"      => $_POST["name"] ?? "",
    "surname"   => $_POST["surname"] ?? "",
    "date"      => $_POST["date"] ?? "",
    "phone"     => $_POST["phone"] ?? "",
    "email"     => $_POST["email"] ?? "",
    "programs"  => $_POST["programs"] ?? "",
    "user_id"   => $me["id"]
];

$applications_file = __DIR__ . '/../data/applications.json';
$data = file_get_contents($applications_file);
$applications = json_decode($data, true) ?? [];

// Save the new application
$applications[] = $new_application;
file_put_contents($applications_file, json_encode($applications, JSON_PRETTY_PRINT), LOCK_EX);

header("Location: ../pages/index.php");
exit;