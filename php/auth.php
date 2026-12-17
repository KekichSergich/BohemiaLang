<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USER_FILE = __DIR__ . '/../data/users.json';
const ROLE_USER = 'user';
const ROLE_ADMIN = 'admin';

// get users form json file: decode the file 
function listUsers(){
  $data = file_get_contents(USER_FILE);
  return json_decode($data, true) ?? [];
}

// save list of users: encode the list in json format, then out this encoded list in the file
function saveUsers($users){
  $json_data = json_encode(array_values($users), JSON_PRETTY_PRINT);
  file_put_contents(USER_FILE, $json_data, LOCK_EX);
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

// stores only user's id the session after sign-in or registration
function log_in_user($id){
  session_regenerate_id(true);
  $_SESSION["user_id"] = $id;
}

function findUserIndex($users, $id){
  foreach($users as $index => $user){
    if ($user["id"] === $id){
      return $index;
    } 
  }
  return null;
}

function is_admin(){
  $user = current_user();
  
  if($user === null){
    return false;
  } else {
    $role = $user["role"] ?? ROLE_USER;
    if ($role === ROLE_ADMIN){
      return true;
    } else {
      return false;
    }
  }
}

function require_login(){
  $user = current_user();

  if($user === null){
    header("Location: ../pages/sign_in.php");
    exit;
  }
}

function require_admin(){
  $user = current_user();

  require_login();   

  if (!is_admin()){
    header("Location: ../pages/index.php");
    exit;
  }
}

// Save form errors and entered values until the next page load (flash message)
function set_form_state($form, $errors, $old){
  $_SESSION["forms"][$form] = [
    "errors" => $errors,
    "old" => $old
  ];
}

//take the saved form state and remove it, so it is hsown only once
function take_form_state($form){
  $state = $_SESSION["forms"][$form] ?? null;
  unset($_SESSION["forms"][$form]);
  return $state ?? ["errors" => [], "old" => []];
}