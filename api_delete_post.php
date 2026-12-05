<?php
require_once('settings.php');
require_once('db.php');

function delete_post($id, $redirect = '') {
  global $pdo;

  if ($id) {
    $sql = "DELETE FROM Posts WHERE id = '$id'";
    $pdo->query($sql);
  }

  if ($redirect) {
    header("Location: $redirect");
  }
}

delete_post($_GET['id'], $_GET['r']);
?>