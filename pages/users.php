<?php
require_once __DIR__ . '/../php/auth.php';
require_admin();

$me = current_user();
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
        <link rel="stylesheet" href="../css/users.css">
        <title>Bohemia Language School</title>
    </head>
    <body>
        <?php require __DIR__ . '/../includes/header.php'; ?>
        <main class="container users">
            <div>
                <h1 class="h1_users">Users list</h1>
                <div>
                    <table>
                        <thead>
                            <tr>
                                <th id="user_login">Login</th>
                                <th id="id">ID</th>
                                <th id="delete">Role</th>
                                <th id="Actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $users_list = listUsers();
                                // Get the total number of users
                                $total_users = count($users_list);

                                // determine the page
                                if (isset($_GET["page"])) {
                                    $page = $_GET["page"];
                                } else {
                                    $page = 1;
                                }

                                //get users for the current page
                                $users_in_the_table = []; 
                                for ($index = ($page - 1) * 7; $index < $page * 7; $index++) {
                                    if (isset($users_list[$index])) {
                                        $users_in_the_table[] = $users_list[$index];
                                    }
                                }
                            ?>
                            <?php foreach ($users_in_the_table as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["login"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                                    <td><?php echo ($row["role"] ?? ROLE_USER) === ROLE_ADMIN ? "Admin" : "User"; ?></td>
                                    <td>
                                        <?php if ($row["id"] === $me["id"]): ?>
                                            (you)
                                        <?php else: ?>
                                            <?php $row_is_admin = ($row["role"] ?? ROLE_USER) === ROLE_ADMIN; ?>

                                            <form action="../php/change_role.php" method="post">
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                                                <input type="hidden" name="role" value="<?php echo $row_is_admin ? ROLE_USER : ROLE_ADMIN; ?>">
                                                <input type="hidden" name="page" value="<?php echo (int) $page; ?>">
                                                <button type="submit"><?php echo $row_is_admin ? "Remove admin" : "Make admin"; ?></button>
                                            </form>

                                            <form action="../php/delete_user.php" method="post">
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                                                <input type="hidden" name="page" value="<?php echo (int) $page; ?>">
                                                <button type="submit">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <nav>
                        <ul>
                            <?php
                                // Output the link with another pages
                                for ($i = 1; $i <= ceil($total_users / 7); $i++) {
                                    echo '<li' . ($page == $i ? ' class="active"' : '') . '><a href="?page=' . $i . '">' . $i . '</a></li>';
                                }
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </main>
        <?php require __DIR__ . '/../includes/footer.php'; ?>
    </body>
</html>