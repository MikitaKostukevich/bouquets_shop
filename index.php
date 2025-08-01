<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Магазин букетов из лент</title>
    <link rel="icon" href="/assets/images/favicon.jpg" type="image/png">
<!-- Leaflet -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- Твой JS -->
<script src="assets/js/script.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <h2>Каталог букетов</h2>
<form method="GET" class="filter-form">
  <input type="text" name="q" placeholder="Поиск по названию или тегам" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  <br>
  <br>
  <input type="number" name="min" placeholder="Мин. цена" value="<?= htmlspecialchars($_GET['min'] ?? '') ?>">
  <input type="number" name="max" placeholder="Макс. цена" value="<?= htmlspecialchars($_GET['max'] ?? '') ?>">
  <br>
  <button type="submit">🔍 Найти</button>
  <button type="button" onclick="window.location.href='<?= strtok($_SERVER["REQUEST_URI"], '?') ?>'">❌ Очистить</button>
</form>


  <div class="catalog">
    <?php
$params = [];
$sql = "SELECT * FROM bouquets WHERE 1";

// Поиск по названию и тегам
if (!empty($_GET['q'])) {
  $sql .= " AND (title LIKE ? OR tags LIKE ?)";
  $q = '%' . $_GET['q'] . '%';
  $params[] = $q;
  $params[] = $q;
}

// Фильтр по цене
if (!empty($_GET['min'])) {
  $sql .= " AND price >= ?";
  $params[] = $_GET['min'];
}
if (!empty($_GET['max'])) {
  $sql .= " AND price <= ?";
  $params[] = $_GET['max'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

    while ($row = $stmt->fetch()) {
echo "<div class='card'>
        <img src='assets/images/{$row['image']}' alt='{$row['title']}'>
        <h3>{$row['title']}</h3>
        <p>{$row['description']}</p>
        <strong>{$row['price']} BYN</strong>
        <button class='order-btn' 
                onclick=\"openOrderForm('{$row['title']}', {$row['price']})\">Оформить заказ</button>
      </div>";

    }
    ?>
  </div>
<div id="orderFormWrapper" style="display:none;" class="order-form-block">
  <h3>Оформление заказа на букет: <span id="selectedBouquetTitle"></span></h3>
  <form action="save_order.php" method="POST">
    <input type="hidden" name="bouquet" id="bouquetInput">
    <input type="hidden" name="price" id="priceInput">

    <label>Ваше имя:</label>
    <input type="text" name="name" required>

    <label>Телефон:</label>
<input type="text" name="phone"
       required
       pattern="^\+375(25|29|33|44)\d{7}$"
       placeholder="+375xxxxxxxxx"
       title="Введите номер в формате +375xxxxxxxxx (всего 13 символов)">


    <label>Дата доставки:</label>
    <input type="date" name="date" required>

    <label>Выберите точку на карте:</label>
    <div id="map" style="height: 300px;"></div>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <label>Адрес вручную (необязательно при выборе на карте):</label>
    <input type="text" name="address" required
       placeholder="Введите адрес вручную"
       title="Адрес обязателен для заполнения">
<div id="addressPreview" style="margin-top:10px; font-style:italic;"></div>

    <button type="submit">Подтвердить заказ</button>
    <button type="button" onclick="closeOrderForm()">Отмена</button>
  </form>
  <div id="orderStatus" style="display:none; margin-top:15px; color:#39844e; font-weight:bold;"></div>
</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const dateInput = document.querySelector("input[name='date']");
  const today = new Date().toISOString().split("T")[0];
  dateInput.setAttribute("min", today);
});
</script>


  <?php include 'includes/footer.php'; ?>
</body>
</html>
