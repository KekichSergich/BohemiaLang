<?php
require_once __DIR__ . '/auth.php';

/** Side of the square avatar in pixels (the same size as it is shown in the header, see .user_img). */
const AVATAR_SIZE = 40;

/** Maximum size of the uploaded avatar file in bytes (2 MB). */
const AVATAR_MAX_BYTES = 2 * 1024 * 1024;

/** Bigger images are refused, so GD does not run out of memory (about 4 bytes per pixel). */
const AVATAR_MAX_PIXELS = 25000000;

// Only a submitted form can create a user
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/sign_up.php");
    exit;
} 

// The form must come from our page and be sent only once (one-time CSRF token)
if (!check_csrf()) {
    set_form_state("sign_up", ["form" => CSRF_ERROR], ["login" => $_POST["login"] ?? ""]);
    header("Location: ../pages/sign_up.php");
    exit;
}

$login = $_POST["login"] ?? "";
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["reppasword"] ?? "";
$avatar = $_FILES["avatar"] ?? null;

/**
 * Create a new user and save them to users.json.
 *
 * @param string $login           User's login (already validated).
 * @param string $password        Plain password; only its hash is stored.
 * @param string $avatar_filename File name of the saved avatar.
 * @param string $id              Unique id of the user.
 * @return void
 */
function addUser($login, $password, $avatar_filename, $id) {
    $users = listUsers();

    $users[] = [
        "login"    => $login,
        "password" => password_hash($password, PASSWORD_DEFAULT),
        "avatar"   => $avatar_filename,
        "id"       => $id,
        "role"     => ROLE_USER
    ];

    saveUsers($users);
}

/**
 * Make a square thumbnail of an uploaded image (JPG or PNG).
 *
 * The biggest square from the centre of the image is cut out (keeps the aspect ratio,
 * nothing is squashed) and scaled down to at most AVATAR_SIZE x AVATAR_SIZE pixels.
 * Small images are not enlarged. The real image type is read from the file itself,
 * not from its name.
 *
 * @param string $src_path Path to the original image (e.g. the uploaded tmp file).
 * @param string $dst_path Where to save the thumbnail.
 * @return bool True if the thumbnail was saved, false otherwise.
 */
function make_thumbnail($src_path, $dst_path) {
    // 1. Real size and type of the image.
    // getimagesize() reads the beginning of the file and returns
    // [0 => width, 1 => height, 2 => IMAGETYPE_* constant, ...], or false if it is not an image.
    $info = getimagesize($src_path);
    if ($info === false) {
        return false;
    }
    $width  = $info[0];
    $height = $info[1];
    $type   = $info[2]; // IMAGETYPE_JPEG or IMAGETYPE_PNG, taken from the file content, not the file name

    // 2. Too big to process safely.
    // GD keeps the opened image in memory (about 4 bytes per pixel),
    // a huge photo could exceed PHP's memory_limit and end with a fatal error.
    if ($width * $height > AVATAR_MAX_PIXELS) {
        return false;
    }

    // 3. Open the original by its real type.
    // imagecreatefrom*() decompresses the file into a GD image object we can work with.
    if ($type === IMAGETYPE_PNG) {
        $src = imagecreatefrompng($src_path);
    } elseif ($type === IMAGETYPE_JPEG) {
        $src = imagecreatefromjpeg($src_path);
    } else {
        return false; // other types (GIF, WebP, ...) are not accepted
    }
    if ($src === false) {
        return false; // the file looks like an image but is broken
    }

    // 4. Biggest square in the centre of the image.
    // The side is limited by the shorter edge; the rest of the longer edge
    // is split in half, so the same amount is cut off on both sides.
    $side  = min($width, $height);
    $src_x = intdiv($width - $side, 2);  // intdiv = integer division, pixel coordinates are whole numbers
    $src_y = intdiv($height - $side, 2);

    // 5. Only scale down, never up.
    // A big image becomes AVATAR_SIZE x AVATAR_SIZE, a smaller one keeps its own size (no blurry upscaling).
    $target = min($side, AVATAR_SIZE);
    $dst = imagecreatetruecolor($target, $target); // empty full-colour canvas, black by default

    // 6. PNG: keep transparency instead of a black background.
    if ($type === IMAGETYPE_PNG) {
        // By default GD "blends" every drawn pixel with the pixel already on the canvas.
        // Our canvas is black, so a transparent pixel of the avatar would be mixed with black
        // and the transparent background would turn black.
        // false = do not blend, write the pixel exactly as it is, including its transparency (alpha).
        imagealphablending($dst, false);

        // By default imagepng() does not save the alpha channel (transparency info) to the file.
        // true = store the alpha channel, so the saved PNG stays transparent.
        // Both lines are needed: the first keeps transparency on the canvas,
        // the second keeps it in the saved file.
        imagesavealpha($dst, true);
    }

    // 7. Copy the square into the canvas and scale it down (smoothly).
    // Arguments: destination, source,
    //            where to put it on the canvas (0, 0),
    //            where to take it from the original ($src_x, $src_y),
    //            size on the canvas ($target x $target),
    //            size of the piece taken from the original ($side x $side).
    // "Resampled" = every new pixel is the average of several original pixels, so the result is smooth
    // (imagecopyresized() would just skip pixels and look grainy).
    imagecopyresampled($dst, $src, 0, 0, $src_x, $src_y, $target, $target, $side, $side);

    // 8. Save in the same format and return true/false (false e.g. when the folder is not writable).
    // 85 = JPEG quality (0-100): visually the same, but a much smaller file.
    // Images are freed automatically when the function ends; imagedestroy() is not needed since PHP 8.
    if ($type === IMAGETYPE_PNG) {
        return imagepng($dst, $dst_path);
    }
    return imagejpeg($dst, $dst_path, 85);
}

// Collect all errors: field name => message
$errors = [];

// Login: length and uniqueness
if (strlen($login) < 4 || strlen($login) > 20) {
    $errors["login"] = "Login must be 4-20 characters long";
} else {
    foreach (listUsers() as $user) {
        if ($user["login"] === $login) {
            $errors["login"] = "This login already exists";
            break;
        }
    }
}

// Password: length and confirmation
if (strlen($password) < 4 || strlen($password) > 20) {
    $errors["password"] = "Password must be 4-20 characters long";
}
if ($password !== $confirm_password) {
    $errors["reppasword"] = "Passwords do not match";
}

// Avatar: required, not too big, a real JPG or PNG image
$extension = "";
if ($avatar === null || $avatar["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["avatar"] = "Please choose an avatar";
} elseif ($avatar["error"] === UPLOAD_ERR_INI_SIZE || $avatar["error"] === UPLOAD_ERR_FORM_SIZE || $avatar["size"] > AVATAR_MAX_BYTES) {
    $errors["avatar"] = "Avatar must be at most 2 MB";
} elseif ($avatar["error"] !== UPLOAD_ERR_OK) {
    $errors["avatar"] = "The avatar could not be uploaded, try again";
} else {
    // The type is read from the file content, not from its name
    // (@ hides the notice getimagesize prints for a tiny non-image file; the result is checked below)
    $info = @getimagesize($avatar["tmp_name"]);
    if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
        $errors["avatar"] = "Avatar must be a JPG or PNG image";
    } elseif ($info[0] * $info[1] > AVATAR_MAX_PIXELS) {
        $errors["avatar"] = "Avatar image is too large, use a smaller one";
    } else {
        $extension = $info[2] === IMAGETYPE_PNG ? "png" : "jpg";
    }
}

// Something is wrong: go back to the form with the errors and the entered login
if (!empty($errors)) {
    set_form_state("sign_up", $errors, ["login" => $login]);
    header("Location: ../pages/sign_up.php");
    exit;
}

// Everything is valid: save a small copy of the avatar (not the original) and the user
$id = uniqid();
$avatar_filename = $id . "." . $extension;
if (!make_thumbnail($avatar["tmp_name"], __DIR__ . '/../data/uploads/' . $avatar_filename)) {
    set_form_state("sign_up", ["avatar" => "The avatar could not be processed, try another image"], ["login" => $login]);
    header("Location: ../pages/sign_up.php");
    exit;
}
addUser($login, $password, $avatar_filename, $id);
log_in_user($id);

header("Location: ../pages/index.php");
exit;
