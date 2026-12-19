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

        <!-- Modal window: edit login / password -->
        <div id="myModal" class="modal">
            <div class="modal-content">
                <nav>
                    <button id="edit_login_button">Edit login</button>
                    <button id="edit_password_button">Edit password</button>
                    <span class="close">&times;</span>
                </nav>

                <form id="edit_login" action="../php/edit_login.php" method="post">
                    <label for="login">Edit login:</label>
                    <input type="text" id="login" name="login" value="<?php echo htmlspecialchars($current_login ?? ""); ?>" required>
                    <input type="submit" id="loginSubmit" class="submitModal" value="Save login">
                    <div class="errorTextModal" id="errorLogin"></div>
                </form>

                <form id="edit_password" action="../php/edit_password.php" method="post">
                    <label for="new_pass">New password:</label>
                    <input type="password" id="new_pass" name="new_pass" required>
                    <div class="errorTextModal" id="errorPass"></div>
                    <input type="submit" class="submitModal" id="passSubmit" value="Save Changes">
                </form>
            </div>
        </div>
    </div>
</header>