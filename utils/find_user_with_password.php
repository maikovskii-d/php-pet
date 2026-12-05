<?php
function find_user_with_password(PDO $pdo, string $name, string $password): ?object
{
  $sql = "SELECT * FROM users
          WHERE name = '$name' AND password = '$password'";

  $stmt = $pdo->query($sql);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  return $user ? (object)$user : null;
}
?>