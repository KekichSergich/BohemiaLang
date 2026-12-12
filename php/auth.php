<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USER_FILE = __DIR__ . '/../data/users.json';
const ROLE_USER = 'user';

// stores only user's id the session after sign-in or registration
function log_in_user($id){
  session_regenerate_id(true);
  $_SESSION["user_id"] = $id;
}

//return logged-in user or null for guest
function current_user(){
  if (!isset($_SESSION["user_id"])){
    return null;
  }

  $users_list = listUsers();

  foreach($users_list as $index => $user){
    if ($user["id"] === $_SESSION["user_id"]){
      return $user;
    }
  }

  $_SESSION = [];            
  return null;
}

// get users form json file: decode the file 
function listUsers(){
  $data = file_get_contents(USER_FILE);
  return json_decode($data, true) ?? [];
}

// save list of users: encode the list in json format, then out this encoded list in the file
function saveUsers($users){
  $json_data = json_encode($users, JSON_PRETTY_PRINT);
  file_put_contents(USER_FILE, $json_data);
}
