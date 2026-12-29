<?php
/**
 * Site header with navigation, user profile and the Edit modal window.
 *
 * Included by every page right after <body>. Reads the current user itself,
 * so a page only needs to include this file.
 */
require_once __DIR__ . '/../php/auth.php';

$user = current_user();
$admin = is_admin();
$current_page = basename($_SERVER["SCRIPT_NAME"]);

// Errors from a failed attempt to change the login or the password (empty if none)
$login_state = take_form_state("edit_login");
$pass_state  = take_form_state("edit_password");

// Open the window right away if one of the forms has an error,
// on the tab that has the error (Login by default)
$open_modal = !empty($login_state["errors"]) || !empty($pass_state["errors"]);
$open_tab   = !empty($pass_state["errors"]) ? "password" : "login";

// Defaults for a guest
$login = "";
$current_login = null;
$file_path = "";

if ($user !== null){
    $login = $user["login"];
    $current_login = $login;
    $file_path = "../data/uploads/" . $user["avatar"];
}
?>
<header>
    <div class="fixed_head container">
        <a href="index.php" class="a_logo a_fixed_head_links">
            BohemiaLang <?php if ($admin) { echo "<span>Admin</span>"; } ?>
        </a>
        <div class="fixed_head_links">
            <a href="working.html" class="a_fixed_head_links">About us</a>
            <a href="programs.php" class="a_fixed_head_links">Courses and programs</a>
            <a href="working.html" class="a_fixed_head_links">Holidays in CR</a>
            <?php if ($user !== null): ?>
                <a href="applications.php" class="a_fixed_head_links"><?php echo $admin ? "Applications" : "My applications"; ?></a>
            <?php endif; ?>
            <?php if ($admin): ?>
                <a href="users.php" class="a_fixed_head_links">Users</a>
            <?php endif; ?>
        </div>
        <div class="div_fixed_head_buttons">
            <?php if ($user !== null): ?>
                <div class="user_profile">
                    <div class="user_profile_container">
                        <h4 class="span_login" id="h4_login"><?php echo htmlspecialchars($login); ?></h4>
                        <div class="logout_edit">
                            <a href="../php/logout.php">Log out</a>
                            <button id="editButton">Edit</button>
                        </div>
                    </div>
                    <img class="user_img" src="<?php echo htmlspecialchars($file_path); ?>" alt="User profile image">
                </div>
            <?php else: ?>
                <a href="sign_in.php" class="a_fixed_head_button sing_in">Sign in</a>
                <a href="sign_up.php" class="a_fixed_head_button sing_up">Sign up</a>
            <?php endif; ?>
        </div>

        <?php if ($user !== null): ?>
        <!-- Modal window: edit login / password (only for signed-in users) -->
        <div id="myModal" class="modal<?php echo $open_modal ? " is_open" : ""; ?>">
            <div class="modal_panel" role="dialog" aria-modal="true" aria-labelledby="edit_title">
                <button type="button" class="modal_close close" aria-label="Close">&times;</button>
                <h2 class="modal_title" id="edit_title">Edit profile</h2>
                <p class="modal_lead">Change the login you sign in with or set a new password.</p>

                <div class="modal_tabs">
                    <button type="button" id="edit_login_button"
                            class="modal_tab<?php echo $open_tab === "login" ? " is_active" : ""; ?>"
                            aria-pressed="<?php echo $open_tab === "login" ? "true" : "false"; ?>">Login</button>
                    <button type="button" id="edit_password_button"
                            class="modal_tab<?php echo $open_tab === "password" ? " is_active" : ""; ?>"
                            aria-pressed="<?php echo $open_tab === "password" ? "true" : "false"; ?>">Password</button>
                </div>

                <form id="edit_login" class="modal_form tab_panel<?php echo $open_tab === "login" ? " is_active" : ""; ?>" action="../php/edit_login.php" method="post" novalidate>
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($current_page); ?>">
                    <div class="field">
                        <label for="login">New login</label>
                        <input type="text" id="login" name="login" autocomplete="username" required
                               value="<?php echo htmlspecialchars($login_state["old"]["login"] ?? $current_login ?? ""); ?>">
                        <p class="field_hint">4 to 20 characters</p>
                    </div>
                    <div class="errorTextModal" id="errorLogin"><?php echo htmlspecialchars($login_state["errors"]["login"] ?? ""); ?></div>
                    <input type="submit" id="loginSubmit" class="modal_submit" value="Save login">
                </form>

                <form id="edit_password" class="modal_form tab_panel<?php echo $open_tab === "password" ? " is_active" : ""; ?>" action="../php/edit_password.php" method="post" novalidate>
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($current_page); ?>">
                    <div class="field">
                        <label for="new_pass">New password</label>
                        <input type="password" id="new_pass" name="new_pass" autocomplete="new-password" required>
                        <p class="field_hint">4 to 20 characters</p>
                    </div>
                    <div class="errorTextModal" id="errorPass"><?php echo htmlspecialchars($pass_state["errors"]["new_pass"] ?? ""); ?></div>
                    <input type="submit" id="passSubmit" class="modal_submit" value="Save password">
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</header>