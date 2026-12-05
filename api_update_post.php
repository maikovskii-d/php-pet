<?php
require_once('settings.php');
require_once('db.php');

function update_post($id, $title, $content) {
  global $pdo;

  $updated = date('Y-m-d H:i:s');
  $sql = "UPDATE Posts
          SET title = '$title',
              content = '$content',
              updated = '$updated'
          WHERE id = '$id'";

  $pdo->query($sql);
}

if (isset($_POST['submit'])) {
  update_post($_POST['id'], $_POST['title'], $_POST['content']);
  header('Location: page_main_page.php');
}
?>