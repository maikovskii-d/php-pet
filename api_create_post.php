<?php
require_once('error.php');
require_once('settings.php');
require_once('db.php');
require_once('utils/get_cookie_user.php');

function create_post($content, $title = '') {
  global $pdo;
  
  if ($content) {
    $user = get_cookie_user();
    $user_id = $user->id;
    $created = date('Y-m-d H:i:s');

    $sql = "INSERT INTO Posts (user_id, title, content, created)
            VALUES ('$user_id', '$title', '$content', '$created')";
    
    try {
      $pdo->query($sql);
    } catch (PDOException $ex) {
      echo 'Ошибка SQL: ' . $ex->getMessage();
  }
  }
}

if (isset($_POST['submit'])) {
  create_post($_POST['content'], $_POST['title']);
  header('Location: page_main_page.php');
}
?>