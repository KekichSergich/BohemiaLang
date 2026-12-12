<?php
require_once __DIR__ . '/auth.php';

echo '<pre>';
echo "\$_SESSION: ";      var_dump($_SESSION);
echo "\ncurrent_user(): "; var_dump(current_user());
echo "\nlistUsers(): ";    var_dump(listUsers());
echo "\nis_admin(): "; var_dump(is_admin());