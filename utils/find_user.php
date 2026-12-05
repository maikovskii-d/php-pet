<?php
function find_user(PDO $pdo, string $name): ?object
{
  $sql = "SELECT * FROM users WHERE name = '$name'";

  $stmt = $pdo->query($sql);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  return $user ? (object)$user : null;
}
?>