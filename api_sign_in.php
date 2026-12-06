<?php
require_once('settings.php');
require_once('db.php');
require_once('utils/polyfills.php');
require_once('utils/get_users.php');
require_once('utils/set_cookie_user.php');

function find_user_with_password(PDO $pdo, string $name, string $password): ?object
{
  $sql = "SELECT * FROM users
          WHERE name = '$name' AND password = '$password'";

  $stmt = $pdo->query($sql);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  return $user ? (object)$user : null;
}

$found_user = find_user_with_password($pdo, $_POST['name'], $_POST['password']);

if ($found_user) {
  set_cookie_user($found_user);
}

header('Location: '.($found_user ? '/page_main_page.php' : '/page_sign_in.php'));
?>