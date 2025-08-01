<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Каталог</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <h2>Готовые букеты</h2>
  <div class="catalog">
    <?php
    $stmt = $pdo->query("SELECT * FROM bouquets");
    while ($row = $stmt->fetch()) {
      echo "<div class='item'>
              <img src='assets/images/{$row['image']}' alt='{$row['title']}'>
              <h3>{$row['title']}</h3>
              <p>{$row['description']}</p>
              <strong>{$row['price']} BYN</strong>
            </div>";
    }
    ?>
  </div>
</body>
</html>
