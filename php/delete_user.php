<?php
/**
 * Delete a user and their avatar file (admin only).
 *
 * Expects POST: user_id, page (page of the users table to return to).
 * An admin cannot delete themselves.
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
$page = (int) ($_POST["page"] ?? 1);

// An admin cannot delete themselves
if ($id !== current_user()["id"]){
  $users = listUsers();
  $i = findUserIndex($users, $id);

  if ($i !== null){
    // Remove the avatar file, if there is one
    $avatar = $users[$i]["avatar"] ?? "";
    $avatar_path = __DIR__ . '/../data/uploads/' . $avatar;
    if ($avatar !== "" && file_exists($avatar_path)){
      unlink($avatar_path);
    }

    unset($users[$i]);
    saveUsers($users);
  }
}

// Back to the same page of the users table (users.php validates the number)
header("Location: ../pages/users.php?page=" . $page);
exit;
