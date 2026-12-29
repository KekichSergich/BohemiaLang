<?php
require_once __DIR__ . '/../php/auth.php';

// Errors and entered values from the last failed attempt (empty if there was none)
$state = take_form_state("sign_up");
$errors = $state["errors"];
$old = $state["old"];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@100;200;300;400;600;800&family=Tilt+Neon&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../css/styles.css">
        <link rel="stylesheet" href="../css/sign.css">
        <title>Sign up</title>
    </head> 
    <body class="sign">
        <form action="../php/registration.php" method="post" id="form" enctype="multipart/form-data" novalidate>
            <?php echo csrf_field(); ?>
            <a href="index.php" class="a_logo a_fixed_head_links">BohemiaLang</a>
            <img src="../images/pc_reversed.png" class="img_form one" alt="PC">
            <img src="../images/marks.png" class="img_form two" alt="Marks">
            <img src="../images/hat.png" class="img_form three" alt="Hat">

            <div class="input_container">
                <div class="label_title">
                    <label for="login">Login</label>
                    <p>*is required</p>
                </div>
                <input type="text" id="login" name="login" minlength="4" maxlength="20" placeholder="min: 4 max: 20" required
                    value="<?php echo htmlspecialchars($old["login"] ?? ""); ?>"
                    class="<?php echo isset($errors["login"]) ? "invalid" : ""; ?>">
                <div class="error_text" id="login_error_text"><?php echo htmlspecialchars($errors["login"] ?? ""); ?></div>
            </div>
 
            <div class="input_container">
                <div class="label_title">
                    <label for="password">Password</label>
                    <p>*is required</p>
                </div>
                <input type="password" id="password" name="password" minlength="4" maxlength="20" placeholder="min: 4 max: 20" required
                    class="<?php echo isset($errors["password"]) ? "invalid" : ""; ?>">
                <div class="error_text" id="password_error_text"><?php echo htmlspecialchars($errors["password"] ?? ""); ?></div>
            </div>

            <div class="input_container">
                <div class="label_title">
                    <label for="reppasword">Repeat password</label>
                    <p>*is required</p>
                </div>
                <input type="password" id="reppasword" name="reppasword" minlength="4" maxlength="20" placeholder="min: 4 max: 20" required
                    class="<?php echo isset($errors["reppasword"]) ? "invalid" : ""; ?>">
                <div class="error_text" id="reppasword_error_text"><?php echo htmlspecialchars($errors["reppasword"] ?? ""); ?></div>
            </div>

            <div class="input_container file">
                <div class="label_title file">
                    <label for="avatar">Avatar</label>
                    <p>*is required</p>
                    <input type="file" id="avatar" name="avatar" accept="image/jpeg, image/png" required
                        class="<?php echo isset($errors["avatar"]) ? "invalid" : ""; ?>">
                </div>
                <div class="error_text" id="avatar_error_text"><?php echo htmlspecialchars($errors["avatar"] ?? ""); ?></div>
            </div>

            <div class="error_text" id="form_error_text"><?php echo htmlspecialchars($errors["form"] ?? ""); ?></div>
            <input id="submitButton" type="submit" value="Sign up">
            <div class="account_question">
                <p>Do you already have an account?</p>
                <a href="sign_in.php">Sign in</a>
            </div>
        </form>
        <script src="../js/validation_registration.js"></script> 
    </body>
</html>