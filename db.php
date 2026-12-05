<?php
$pdo = new PDO(
  'pgsql:host=db;port=5432;dbname=app',
  'app',
  'app_password'
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>