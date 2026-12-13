<?php 
require_once __DIR__ . '/../php/auth.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
  header("Location: ../pages/users.php");
  exit;
}

$id = $_POST["user_id"];
$page = (int)($_POST["page"] ?? 1);

// An admin cannot delete themselves
if ($id !== current_user()["id"]){
    $users = listUsers();
    $i = findUserIndex($users, $id);
    error_log("delete: id=$id, index=" . var_export($i, true));

    if ($i !== null){
        $avatar = $users[$i]["avatar"] ?? "";
        $avatar_path = __DIR__ . '/../data/uploads/' . $avatar;
        error_log("delete: avatar='$avatar', path=$avatar_path");
        error_log("delete: file_exists=" . var_export(file_exists($avatar_path), true));

        if ($avatar !== "" && file_exists($avatar_path)){
            $ok = unlink($avatar_path);
            error_log("delete: unlink=" . var_export($ok, true));
        }

        unset($users[$i]);
        saveUsers($users);
        error_log("delete: users left=" . count($users));
    }
}

header("Location: ../pages/users.php?=" . $page);
exit;
?>