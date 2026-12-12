<?php 
require_once __DIR__ . '/../php/auth.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
  header("Location: ../pages/users.php");
  exit;
}

$id = $_POST["user_id"] ?? "";
$role = $_POST["role"] ?? "";
$page = (int) ($_POST["page"] ?? 1);

if(in_array($role, [ROLE_ADMIN, ROLE_USER], true) && $id !== current_user()["id"]){
  $users = listUsers();
  $i = findUserIndex($users, $id);

  if ($i !== null){
    $users[$i]["role"] = $role;
    saveUsers($users);
  }

  header("Location: ../pages/users.php?=" . $page);
  exit;
}
