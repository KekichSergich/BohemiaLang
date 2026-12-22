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
                    <p>You have no applications yet. <a href="programs.php">Choose a program</a></p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <?php if ($admin): ?>
                                    <th>User</th>
                                <?php endif; ?>
                                <th>Name</th>
                                <th>Surname</th>
                                <th>Date of birth</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Program</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apps as $app): ?>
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
                <?php endif; ?>
            </div>
        </main>
        <?php require __DIR__ . '/../includes/footer.php'; ?>
    </body>
</html>