<?php
require_once __DIR__ . '/../php/auth.php';
require_admin();

$me = current_user();

// ---------- Pagination ----------
const USERS_PER_PAGE = 7;

$users_list  = listUsers();
$total_users = count($users_list);
$total_pages = max(1, (int) ceil($total_users / USERS_PER_PAGE));

// ?page= must be a whole number from 1 to $total_pages, otherwise show page 1
$page = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => $total_pages]
]);

if ($page === false) {
    $page = 1;
}

// Only the users of the current page
$users_in_the_table = array_slice($users_list, ($page - 1) * USERS_PER_PAGE, USERS_PER_PAGE);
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
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                                                <input type="hidden" name="role" value="<?php echo $row_is_admin ? ROLE_USER : ROLE_ADMIN; ?>">
                                                <input type="hidden" name="page" value="<?php echo $page; ?>">
                                                <button type="submit"><?php echo $row_is_admin ? "Remove admin" : "Make admin"; ?></button>
                                            </form>

                                            <form action="../php/delete_user.php" method="post">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row["id"]); ?>">
                                                <input type="hidden" name="page" value="<?php echo $page; ?>">
                                                <button type="submit">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Pages">
                            <ul>
                                <?php if ($page > 1): ?>
                                    <li><a href="?page=<?php echo $page - 1; ?>">Předchozí</a></li>
                                <?php else: ?>
                                    <li class="disabled">Předchozí</li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li<?php echo $i === $page ? ' class="active"' : ''; ?>>
                                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li><a href="?page=<?php echo $page + 1; ?>">Další</a></li>
                                <?php else: ?>
                                    <li class="disabled">Další</li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </main>
        <?php require __DIR__ . '/../includes/footer.php'; ?>
    </body>
</html>