<?php
require_once __DIR__ . '/auth.php';
require_login();

// Only a submitted form can create an application
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/cvut_program.php");
    exit;
}

// The form must come from our page and be sent only once (one-time CSRF token)
if (!check_csrf()) {
    set_form_state("apply", ["form" => CSRF_ERROR], []);
    header("Location: ../pages/cvut_program.php");
    exit;
}

$name    = trim($_POST["name"] ?? "");
$surname = trim($_POST["surname"] ?? "");
$date    = trim($_POST["date"] ?? "");
$phone   = trim($_POST["phone"] ?? "");
$email   = trim($_POST["email"] ?? "");
$program = $_POST["programs"] ?? "";

// Collect all errors: field name => message
$errors = [];

// Name and surname: required, 1-50 characters (the "u" flag counts letters, not bytes)
if (!preg_match('/^.{1,50}$/u', $name)) {
    $errors["name"] = $name === "" ? "Enter your name" : "Name must be at most 50 characters long";
}
if (!preg_match('/^.{1,50}$/u', $surname)) {
    $errors["surname"] = $surname === "" ? "Enter your surname" : "Surname must be at most 50 characters long";
}

// Date of birth: a real date, not in the future, age 15-100
$birth = DateTime::createFromFormat("!Y-m-d", $date);
$today = new DateTime("today");

if ($birth === false || $birth->format("Y-m-d") !== $date) {
    $errors["date"] = "Enter a valid date of birth";
} elseif ($birth > $today) {
    $errors["date"] = "Date of birth cannot be in the future";
} else {
    $age = $birth->diff($today)->y;
    if ($age < 15 || $age > 100) {
        $errors["date"] = "Applicants must be 15 to 100 years old";
    }
}

// Phone: digits and spaces, optional + at the start, 9-15 digits
$digits = preg_replace('/\D/', '', $phone);
if (!preg_match('/^\+?[0-9 ]+$/', $phone) || strlen($digits) < 9 || strlen($digits) > 15) {
    $errors["phone"] = "Enter a phone number with 9 to 15 digits, e.g. +420 123 456 789";
}

// Email: a valid address
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors["email"] = "Enter a valid email address, e.g. name@example.com";
}

// Program: one of the programs in the list
$programs = ["technical program", "economical program", "humanitarian program", "medical program", "art program"];
if (!in_array($program, $programs, true)) {
    $errors["programs"] = "Choose a program from the list";
}

// Something is wrong: go back to the form with the errors and the entered values
if (!empty($errors)) {
    set_form_state("apply", $errors, [
        "name"     => $name,
        "surname"  => $surname,
        "date"     => $date,
        "phone"    => $phone,
        "email"    => $email,
        "programs" => $program
    ]);
    header("Location: ../pages/cvut_program.php");
    exit;
}

// Everything is valid: save the application
$me = current_user();

$new_application = [
    "name"     => $name,
    "surname"  => $surname,
    "date"     => $date,
    "phone"    => $phone,
    "email"    => $email,
    "programs" => $program,
    "user_id"  => $me["id"]
];

$applications_file = __DIR__ . '/../data/applications.json';
$data = file_get_contents($applications_file);
$applications = json_decode($data, true) ?? [];

$applications[] = $new_application;
file_put_contents($applications_file, json_encode($applications, JSON_PRETTY_PRINT), LOCK_EX);

header("Location: ../pages/index.php");
exit;