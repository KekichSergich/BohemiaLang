<?php
/**
 * Change the role of a user (admin only).
 *
 * Expects POST: user_id, role ("user" or "admin"), page (page of the users table to return to).
 * An admin cannot change their own role.
 */
require_once __DIR__ . '/../php/auth.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
  header("Location: ../pages/users.php");
  exit;
}

// The form must come from our page and be sent only once (one-time CSRF token)
if (!check_csrf()) {
  header("Location: ../pages/users.php");
  exit;
}

$id   = $_POST["user_id"] ?? "";
$role = $_POST["role"] ?? "";
$page = (int) ($_POST["page"] ?? 1);

if (in_array($role, [ROLE_ADMIN, ROLE_USER], true) && $id !== current_user()["id"]){
  $users = listUsers();
  $i = findUserIndex($users, $id);

  if ($i !== null){
    $users[$i]["role"] = $role;
    saveUsers($users);
  }
}

// Back to the same page of the users table (users.php validates the number)
header("Location: ../pages/users.php?page=" . $page);
exit;
