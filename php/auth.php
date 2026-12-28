<?php
/**
 * Authentication and user storage module.
 *
 * The only place that works with the session and with data/users.json.
 * Every page and form handler includes this file first (require_once)
 * and uses its functions instead of touching $_SESSION or the file directly.
 */

// Start the session only if it is not running yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USER_FILE = __DIR__ . '/../data/users.json';

const ROLE_USER = 'user';

const ROLE_ADMIN = 'admin';

/**
 * Load all users from users.json.
 *
 * @return array List of users; an empty array if the file is empty or invalid.
 */
function listUsers(){
  $data = file_get_contents(USER_FILE);
  return json_decode($data, true) ?? [];
}

/**
 * Save the list of users to users.json.
 *
 * The array is re-indexed with array_values() so it is always saved
 * as a JSON list (after unset() the indexes would have gaps).
 * LOCK_EX prevents two requests from writing the file at the same time.
 *
 * @param array $users List of users to save.
 * @return void
 */
function saveUsers($users){
  $json_data = json_encode(array_values($users), JSON_PRETTY_PRINT);
  file_put_contents(USER_FILE, $json_data, LOCK_EX);
}

/**
 * Return the user who is currently signed in.
 *
 * The user is always read fresh from users.json by the id stored in the session,
 * so changes of login or role take effect immediately. If the user has been
 * deleted while signed in, the session is cleared and they become a guest.
 *
 * @return array|null The current user, or null for a guest.
 */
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

/**
 * Log the user in.
 *
 * Regenerates the session id (protection against session fixation)
 * and stores only the user's id in the session; login, avatar and role
 * are always read from users.json by this id.
 *
 * @param string $id Id of the user who has just signed in or registered.
 * @return void
 */
function log_in_user($id){
  session_regenerate_id(true);
  $_SESSION["user_id"] = $id;
}

/**
 * Find the position of a user in the list by id.
 *
 * The index is needed to change or delete the user in the array itself,
 * e.g. $users[$i]["role"] = ROLE_ADMIN or unset($users[$i]).
 *
 * @param array  $users List of users (from listUsers()).
 * @param string $id    Id of the user to find.
 * @return int|null Index of the user in the array, or null if there is no such user.
 */
function findUserIndex($users, $id){
  foreach($users as $index => $user){
    if ($user["id"] === $id){
      return $index;
    }
  }
  return null;
}

/**
 * Check whether the current user is an administrator.
 * 
 * Users without the "role" field are treated as regular users.
 *
 * @return bool True if a user is signed in and has the admin role.
 */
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

/**
 * Allow only signed-in users to continue.
 *
 * Call it at the top of a page or handler. A guest is redirected
 * to the sign-in page and the script stops.
 *
 * @return void
 */
function require_login(){
  $user = current_user();

  if($user === null){
    header("Location: ../pages/sign_in.php");
    exit;
  }
}

/**
 * Allow only administrators to continue.
 *
 * Call it at the top of a page or handler. A guest is redirected
 * to the sign-in page, a regular user to the main page; the script stops.
 *
 * @return void
 */
function require_admin(){
  require_login();

  if (!is_admin()){
    header("Location: ../pages/index.php");
    exit;
  }
}

/**
 * Save the state of a form until the next page load (flash message).
 *
 * Used by a form handler before redirecting back to the form page.
 *
 * @param string $form   Name of the form, e.g. "sign_up" or "sign_in".
 * @param array  $errors Error messages: field name => message.
 * @param array  $old    Values entered by the user to fill the form again: field name => value.
 * @return void
 */
function set_form_state($form, $errors, $old){
  $_SESSION["forms"][$form] = [
    "errors" => $errors,
    "old" => $old
  ];
}

/**
 * Take the saved state of a form and remove it from the session,
 * so the errors are shown only once.
 *
 * @param string $form Name of the form, e.g. "sign_up" or "sign_in".
 * @return array Array with keys "errors" and "old"; both are empty if nothing was saved.
 */
function take_form_state($form){
  $state = $_SESSION["forms"][$form] ?? null;
  unset($_SESSION["forms"][$form]);
  return $state ?? ["errors" => [], "old" => []];
}

/**
 * Return the CSRF token of the current session. Create it if there is none.
 * 
 * The token is a long random string known only to this session. Every form that changes
 * data sends it back in a hidden field, so a request forged on another website
 * (which cannot read our pages) is refused.
 * 
 * * @return string The token (64 hex characters).
 */

function csrf_token(){
  if (empty($_SESSION["csrf_token"])){
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
  }
  return $_SESSION["csrf_token"];
}

/**
 * HTML of the hidden form field with the CSRF token.
 * Put it inside every form that changes data: <?php echo csrf_field(); ?>
 *
 * @return string The <input type="hidden"> element.
 */
function csrf_field(){
  return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/** Message shown when the CSRF token is missing, wrong or already used. */
const CSRF_ERROR = "The form has expired, please submit it again";

/**
 * Check the CSRF token sent with a form and throw it away (one-time token).
 *
 * After the check the next page gets a new token, so the same form
 * cannot be sent twice (e.g. by refreshing the page after submitting).
 *
 * @return bool True if the sent token matches the one in the session.
 */
function check_csrf(){
  $sent  = $_POST["csrf_token"] ?? "";
  $saved = $_SESSION["csrf_token"] ?? "";

  // One-time: the token is used up whatever the result
  unset($_SESSION["csrf_token"]);

  return is_string($sent) && $saved !== "" && hash_equals($saved, $sent);
}