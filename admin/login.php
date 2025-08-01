<?php
session_start();
$error = '';
if ($_COOKIE['admin_auth'] !== 'true') {
  http_response_code(403);
  exit('⛔ Доступ запрещён');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username === 'admin' && $password === 'nfuwQZW!9$cQ') {
    $_SESSION['admin'] = true;
    header('Location: dashboard.php');
    exit;
  } else {
    $error = 'Неверный логин или пароль';
  }
}
?>

<form method="POST">
  <h2>Вход в админ-панель</h2>
  <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
  <label>Логин:</label>
  <input type="text" name="username" required>
  <label>Пароль:</label>
  <input type="password" name="password" required>
  <button type="submit">Войти</button>
</form>
