<?php
require_once('settings.php');
require_once('db.php');

if ($_GET['id']) {
  $id = $_GET['id'];
  $sql = "DELETE FROM Users WHERE id = '$id'";

  $pdo->query($sql);
}

if ($_GET['r']) {
  $redirect = $_GET['r'];
  header("Location: $redirect");
}
?>