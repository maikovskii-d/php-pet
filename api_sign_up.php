<?php
require_once('error.php');
require_once('settings.php');
require_once('db.php');
require_once('utils/set_cookie_user.php');

$post_name = $_POST['name'];
$post_password = $_POST['password'];

function find_user(PDO $pdo, string $name): ?object
{
  $sql = "SELECT * FROM Users WHERE name = '$name'";

  $stmt = $pdo->query($sql);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  return $user ? (object)$user : null;
}

$found_user = find_user($pdo, $post_name);

if (!$found_user) {
  $sql = "INSERT INTO Users (name, password, role)
          VALUES ('$post_name', '$post_password', 'customer')";

  echo '<pre>Выполняется запрос: '.htmlspecialchars($sql).'</pre>';

  try {
    $pdo->query($sql);
    $new_user_id = $pdo->lastInsertId();

    $sql = "SELECT * FROM Users WHERE id = '$new_user_id'";

    $stmt = $pdo->query($sql);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    set_cookie_user($user);
  } catch (PDOException $ex) {
      echo 'Ошибка SQL: ' . $ex->getMessage();
  }
}
else {
  echo 'Found';
}

header('Location: '.($found_user ? '/page_sign_up.php?already_exist='.$post_name : '/page_main_page.php'));
?>