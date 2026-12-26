<?php
require_once __DIR__ . '/../php/auth.php';
require_login();

$me    = current_user();
$admin = is_admin();

// Read all applications from the JSON file (empty array if the file is missing or broken)
$all_apps = [];
$file = __DIR__ . '/../data/applications.json';
if (file_exists($file)) {
    $decoded = json_decode(file_get_contents($file), true);
    if (is_array($decoded)) {
        $all_apps = $decoded;
    }
}

// Admin sees every application, a user only his own
$apps = [];
foreach ($all_apps as $app) {
    if ($admin || ($app["user_id"] ?? null) === $me["id"]) {
        $apps[] = $app;
    }
}

// ---------- Sorting ----------
// Columns that can be sorted (key in the JSON => allowed value of ?sort=)
$sortable = ["name", "surname", "date", "email", "programs"];

// Read ?sort= and ?dir= from the URL, fall back to defaults if missing or not allowed
$sort = $_GET["sort"] ?? "date";
if (!in_array($sort, $sortable, true)) {
    $sort = "date";
}
$dir = ($_GET["dir"] ?? "") === "desc" ? "desc" : "asc";

// Sort applications by the chosen column (case-insensitive); "desc" flips the result
usort($apps, function ($a, $b) use ($sort, $dir) {
    $result = strcasecmp($a[$sort] ?? "", $b[$sort] ?? "");
    return $dir === "desc" ? -$result : $result;
});

/**
 * Builds a column header link that sorts the table by this column.
 * Clicking the active column again switches the direction (asc <-> desc).
 *
 * @param string $column Key of the column (one of $sortable)
 * @param string $title  Text shown in the table header
 * @param string $sort   Currently sorted column
 * @param string $dir    Current direction: "asc" or "desc"
 * @return string HTML of the link
 */
function sort_link($column, $title, $sort, $dir){
    $is_active = $column === $sort;
    $new_dir   = ($is_active && $dir === "asc") ? "desc" : "asc";
    $arrow     = $is_active ? ($dir === "asc" ? " ▲" : " ▼") : "";

    return '<a class="sort_link" href="?sort=' . $column . '&amp;dir=' . $new_dir . '">'
         . htmlspecialchars($title) . $arrow . '</a>';
}

// ---------- Pagination ----------
const APPS_PER_PAGE = 5;

$total_apps  = count($apps);
$total_pages = max(1, (int) ceil($total_apps / APPS_PER_PAGE));

// ?page= must be a whole number from 1 to $total_pages, otherwise show page 1
$page = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => $total_pages]
]);
if ($page === false) {
    $page = 1;
}

// Only the applications of the current page
$apps_on_page = array_slice($apps, ($page - 1) * APPS_PER_PAGE, APPS_PER_PAGE);

/**
 * Builds the URL of a page of the table, keeping the current sorting.
 *
 * @param int    $page Page number
 * @param string $sort Currently sorted column
 * @param string $dir  Current direction: "asc" or "desc"
 * @return string URL for the href attribute (already escaped for HTML)
 */
function page_url($page, $sort, $dir){
    return '?sort=' . $sort . '&amp;dir=' . $dir . '&amp;page=' . $page;
}

// For the admin's "User" column: map user id => login (built once, not in every row)
$logins = [];
if ($admin) {
    foreach (listUsers() as $u) {
        $logins[$u["id"]] = $u["login"];
    }
}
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
        <title><?php echo $admin ? "Applications" : "My applications"; ?></title>
    </head>
    <body>
        <?php require __DIR__ . '/../includes/header.php'; ?>
        <main class="container users">
            <div>
                <h1 class="h1_users"><?php echo $admin ? "All applications" : "My applications"; ?></h1>

                <?php if (empty($apps)): ?>
                    <p class="empty_text">You have no applications yet. <a href="programs.php">Choose a program</a></p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <?php if ($admin): ?>
                                    <th>User</th>
                                <?php endif; ?>
                                <th><?php echo sort_link("name", "Name", $sort, $dir); ?></th>
                                <th><?php echo sort_link("surname", "Surname", $sort, $dir); ?></th>
                                <th><?php echo sort_link("date", "Date of birth", $sort, $dir); ?></th>
                                <th>Phone</th>
                                <th><?php echo sort_link("email", "Email", $sort, $dir); ?></th>
                                <th><?php echo sort_link("programs", "Program", $sort, $dir); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apps_on_page as $app): ?>
                                <tr>
                                    <?php if ($admin): ?>
                                        <td><?php echo htmlspecialchars($logins[$app["user_id"] ?? ""] ?? "(unknown)"); ?></td>
                                    <?php endif; ?>
                                    <td><?php echo htmlspecialchars($app["name"] ?? ""); ?></td>
                                    <td><?php echo htmlspecialchars($app["surname"] ?? ""); ?></td>
                                    <td><?php echo htmlspecialchars($app["date"] ?? ""); ?></td>
                                    <td><?php echo htmlspecialchars($app["phone"] ?? ""); ?></td>
                                    <td><?php echo htmlspecialchars($app["email"] ?? ""); ?></td>
                                    <td><?php echo htmlspecialchars(ucfirst($app["programs"] ?? "")); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Pages">
                            <ul>
                                <?php if ($page > 1): ?>
                                    <li><a href="<?php echo page_url($page - 1, $sort, $dir); ?>">Předchozí</a></li>
                                <?php else: ?>
                                    <li class="disabled">Předchozí</li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li<?php echo $i === $page ? ' class="active"' : ''; ?>>
                                        <a href="<?php echo page_url($i, $sort, $dir); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li><a href="<?php echo page_url($page + 1, $sort, $dir); ?>">Další</a></li>
                                <?php else: ?>
                                    <li class="disabled">Další</li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
        <?php require __DIR__ . '/../includes/footer.php'; ?>
    </body>
</html>
