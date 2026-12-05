<?php
require_once('error.php');
require_once('settings.php');
require_once('db.php');
require_once('utils/check_cookie_user.php');
require_once('utils/get_cookie_user.php');
require_once('components/StartComponent.php');
require_once('components/EndComponent.php');
require_once('components/HeaderComponent.php');
require_once('forms/UpdatePostForm.php');

$user = get_cookie_user();

$sql = "SELECT * FROM Posts WHERE id = '".$_GET['id']."'";

$stmt = $pdo->query($sql);
$editing_post = (object)$stmt->fetch(PDO::FETCH_ASSOC);
?>
<?=StartComponent('Post Editor')?>
<?=HeaderComponent($user)?>
<main class="main_content">
  <?=UpdatePostForm($editing_post)?>
</main>
<?=EndComponent()?>