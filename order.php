<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Оформление заказа</title>
    <link rel="icon" href="/assets/images/favicon.jpg" type="image/png">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>
<body>
  <h2>Доставка</h2>
  <form action="save_order.php" method="POST">
    <input type="hidden" name="bouquet" value="<?php echo $_POST['flower'] ?? ''; ?>">
    <input type="hidden" name="price" value="<?php echo $_POST['price'] ?? 0; ?>">

    <label>Ваше имя:</label>
    <input type="text" name="name" required>

    <label>Телефон:</label>
    <input type="text" name="phone" required>

    <label>Дата доставки:</label>
    <input type="date" name="date" required>

    <label>Выберите точку на карте:</label>
    <div id="map" style="height: 300px;"></div>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <button type="submit">Заказать</button>
  </form>

  <script>
    let map = L.map('map').setView([53.9, 27.5667], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    let marker;
    map.on('click', function(e) {
      if (marker) map.removeLayer(marker);
      marker = L.marker(e.latlng).addTo(map);
      document.getElementById('lat').value = e.latlng.lat;
      document.getElementById('lng').value = e.latlng.lng;
    });
  </script>
</body>
</html>
