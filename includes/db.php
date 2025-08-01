<?php
$host = '127.0.0.1';
$db = 'cz00648_bouquets';
$user = 'cz00648_bouquets';
$pass = 'nfuwQZW!9$cQ';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
  die("Ошибка подключения: " . $e->getMessage());
}
?>
