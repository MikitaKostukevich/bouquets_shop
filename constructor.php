<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Конструктор букета</title>
  <link rel="icon" href="/assets/images/favicon.jpg" type="image/png">
  <link rel="stylesheet" href="assets/css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    body {
      font-family: sans-serif;
      padding: 30px;
      background: #f9f5f8;
      color: #444;
    }
    form {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
select {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  background: linear-gradient(to right, #fff, #fefcfe);
  box-shadow: 0 2px 6px rgba(0,0,0,0.03);
  font-size: 15px;
  font-family: inherit;
  color: #444;
  transition: border 0.2s ease, box-shadow 0.2s ease;
  appearance: none;
  background-image:
    url("data:image/svg+xml;charset=UTF-8,%3Csvg width='14' height='10' viewBox='0 0 14 10' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1l6 6 6-6' stroke='%23999' stroke-width='2' fill='none' fill-rule='evenodd'/%3E%3C/svg%3E"),
    linear-gradient(to right, #fff, #fefcfe);
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 14px 10px, 100%;
}

select:focus {
  border-color: #a54597;
  box-shadow: 0 0 0 3px rgba(165, 69, 151, 0.2);
  outline: none;
}

select:hover {
  border-color: #a54597;
}

    button {
      margin-top: 20px;
      padding: 10px 20px;
      background: #a54597;
      border: none;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
    }
    #orderFormWrapper {
      display: none;
      margin-top: 50px;
      max-width: 600px;
      margin-inline: auto;
    }
    #orderStatus {
      margin-top: 15px;
      font-weight: bold;
      display: none;
    }
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>
<h2 style="text-align:center;">🌷 Собери свой букет</h2>

<form id="constructorForm" onsubmit="handleConstructorSubmit(event)">
  <label>Количество цветов:</label>
  <input type="number" id="quantityInput" value="1" min="1" max="1100" onchange="updatePrice()">

  <label>Пышность:</label>
  <select id="volumeSelect" onchange="updatePrice()">
    <option data-price="0">Плотная</option>
    <option data-price="0">Пышная</option>
    <option data-price="5">Экстра-пышная (+5 BYN)</option>
  </select>

  <label>Оформление:</label>
  <select id="styleSelect" onchange="updatePrice()">
    <option data-price="0">Классика</option>
    <option data-price="10">В коробке (+10 BYN)</option>
    <option data-price="15">В корзине (+15 BYN)</option>
  </select>

  <label>Цвет оформления:</label>
  <select id="colorSelect" onchange="updatePrice()">
    <option data-price="0">Классический</option>
    <option data-price="0">Пастельный </option>
    <option data-price="0">Яркий </option>
    <option data-price="0">Индивидуальный </option>
  </select>
<div style="margin-bottom: 10px;">
  <label><input type="checkbox" id="topperCheckbox" onchange="updatePrice()"> Топпер (+10 BYN)</label><br>
  <label><input type="checkbox" id="toyCheckbox" onchange="toggleToySelect()"> Мягкая игрушка</label>

  <div id="toySelectWrapper" style="margin-top:10px; display:none;">
    <select id="toyPriceSelect" onchange="updatePrice()">
      <option value="0">Без игрушки</option>
      <option value="5">Маленькая (+5 BYN)</option>
      <option value="10">Средняя (+10 BYN)</option>
      <option value="15">Крупная (+15 BYN)</option>
      <option value="20">Плюшевая коробка (+20 BYN)</option>
    </select>
  </div>
</div>

<label>Тип розы:</label>
<select id="roseTypeSelect" onchange="updatePrice()">
  <option data-extra="0">Обычные</option>
  <option data-extra="1">С блёстками (+1 BYN за каждую)</option>
</select>

<label>Цвет розы:</label>
<select id="roseColorSelect">
  <option>Бежевый</option>
  <option>Белый</option>
  <option>Голубой</option>
  <option>Жёлтый</option>
  <option>Зелёный</option>
  <option>Коричневый</option>
  <option>Красный</option>
  <option>Оранжевый</option>
  <option>Розовый</option>
  <option>Серый</option>
  <option>Синий</option>
  <option>Фиолетовый</option>
  <option>Чёрный</option>
  <option>Пудровый</option>
  <option>Бордовый</option>
  <option>Сиреневый</option>
  <option>Лиловый</option>
  <option>Мокрый асфальт</option>
  <option>Бирюзовый</option>
  <option>Серебристый</option>
  <option>Шампань</option>
</select>

  <label>Комментарий к заказу:</label>
  <textarea id="commentInput" rows="3" placeholder="Ваши пожелания..."></textarea>

  <p>💰 Итоговая стоимость: <span id="price">0</span> BYN</p>
  <input type="hidden" id="priceFinal">

  <button type="submit">Оформить заказ</button>
</form>

<div id="orderFormWrapper">
  <h3>📦 Оформление заказа</h3>
  <form id="orderForm">
    <input type="hidden" name="bouquet" value="Конструктор">
    <input type="hidden" name="price" id="orderPrice">

    <label>Ваше имя:</label>
    <input type="text" name="name" required>

    <label>Телефон:</label>
    <input type="text" name="phone" required
pattern="^\+375(25|29|33|44)\d{7}$"
  placeholder="+375xxxxx-xx-xx"
  title="Телефон должен быть в формате +375xxxxxxxxx">


    <label>Дата доставки:</label>
    <input type="date" name="date" required>

    <label>Выберите точку на карте:</label>
    <div id="map" style="height: 300px; margin-top:10px;"></div>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <label>Адрес вручную (необязательно):</label>
    <input type="text" name="address" required
       placeholder="Введите адрес вручную"
       title="Адрес обязателен для заполнения">
    <div id="addressPreview" style="margin-top:10px; font-style:italic;"></div>
<input type="hidden" name="quantity" id="hiddenQuantity">
<input type="hidden" name="volume" id="hiddenVolume">
<input type="hidden" name="style" id="hiddenStyle">
<input type="hidden" name="color" id="hiddenColor">
<input type="hidden" name="comment" id="hiddenComment">
<input type="hidden" name="topper" id="hiddenTopper">
<input type="hidden" name="toy" id="hiddenToy">
<input type="hidden" name="rose_type" id="hiddenRoseType">
<input type="hidden" name="rose_color" id="hiddenRoseColor">

    <button type="submit">Подтвердить заказ</button>
    <button type="button" onclick="closeOrderForm()">Отмена</button>
  </form>
  <div id="orderStatus"></div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
let leafletMapInitialized = false;

function updatePrice() {
  const quantity = parseInt(document.getElementById("quantityInput").value) || 1;
  const volumePrice = parseFloat(document.getElementById("volumeSelect").selectedOptions[0].dataset.price);
  const stylePrice = parseFloat(document.getElementById("styleSelect").selectedOptions[0].dataset.price);
  const colorPrice = parseFloat(document.getElementById("colorSelect").selectedOptions[0].dataset.price);
  const roseExtra = parseFloat(document.getElementById("roseTypeSelect").selectedOptions[0].dataset.extra);
  const topperPrice = document.getElementById("topperCheckbox").checked ? 10 : 0;
  const toyPrice = document.getElementById("toyCheckbox").checked 
                   ? parseFloat(document.getElementById("toyPriceSelect").value) || 0 
                   : 0;

  const basePrice = 5;
  const total = (basePrice + roseExtra) * quantity + volumePrice + stylePrice + colorPrice + topperPrice + toyPrice;

  document.getElementById("price").innerText = total.toFixed(2);
  document.getElementById("priceFinal").value = total;
}
function toggleToySelect() {
  const wrapper = document.getElementById("toySelectWrapper");
  wrapper.style.display = document.getElementById("toyCheckbox").checked ? "block" : "none";
  updatePrice();
}

function handleConstructorSubmit(e) {
  e.preventDefault();

  const price = document.getElementById("priceFinal").value;

  // Основные характеристики
  document.getElementById("hiddenQuantity").value     = document.getElementById("quantityInput").value;
  document.getElementById("hiddenVolume").value       = document.getElementById("volumeSelect").value;
  document.getElementById("hiddenStyle").value        = document.getElementById("styleSelect").value;
  document.getElementById("hiddenColor").value        = document.getElementById("colorSelect").value;
  document.getElementById("hiddenComment").value      = document.getElementById("commentInput").value;

  // Дополнительные опции
  document.getElementById("hiddenTopper").value       = document.getElementById("topperCheckbox").checked ? "Да" : "Нет";
  document.getElementById("hiddenToy").value          = document.getElementById("toyCheckbox").checked
    ? document.getElementById("toyPriceSelect").selectedOptions[0].text
    : "Нет";
  document.getElementById("hiddenRoseType").value     = document.getElementById("roseTypeSelect").value;
  document.getElementById("hiddenRoseColor").value    = document.getElementById("roseColorSelect").value;

  // Цена
  document.getElementById("orderPrice").value         = price;

  // Показ формы и инициализация карты
  document.getElementById("orderFormWrapper").style.display = "block";
  document.getElementById("orderFormWrapper").scrollIntoView({ behavior: "smooth" });

  if (!leafletMapInitialized) {
    initMap();
    leafletMapInitialized = true;
  }
}


function closeOrderForm() {
  document.getElementById("orderFormWrapper").style.display = "none";
}
document.addEventListener("DOMContentLoaded", () => {
  const dateField = document.querySelector("input[name='date']");
  const today = new Date().toISOString().split("T")[0];
  dateField.setAttribute("min", today);
});

function initMap() {
  let map = L.map('map').setView([53.9, 27.5667], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

  let marker;

  map.on('click', function(e) {
    const { lat, lng } = e.latlng;
    if (marker) map.removeLayer(marker);
    marker = L.marker(e.latlng).addTo(map);

    document.getElementById('lat').value = lat;
    document.getElementById('lng').value = lng;

    const addressField = document.querySelector("input[name='address']");
    addressField.value = "Определение адреса...";
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`, {
      headers: { 'User-Agent': 'flower-shop-order/1.0' }
    })
    .then(response => response.json())
    .then(data => {
      const address = data.display_name || '';
      addressField.value = address;
    })
    .catch(() => addressField.value = '');
  });
}

document.getElementById("orderForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const form = this;
  const formData = new FormData(form);

  fetch("save_order.php", {
    method: "POST",
    body: formData
  }).then(response => {
    const status = document.getElementById("orderStatus");
    status.style.display = "block";
    if (response.ok) {
      status.style.color = "#39844e";
      status.innerText = "✅ Заказ оформлен и уведомление отправлено!";
      form.reset();
    } else {
      status.style.color = "#d03c3c";
      status.innerText = "⚠️ Ошибка при оформлении заказа";
    }
  }).catch(() => {
    const status = document.getElementById("orderStatus");
    status.style.display = "block";
    status.style.color = "#d03c3c";
    status.innerText = "❌ Не удалось отправить заказ. Попробуйте позже.";
  });
});

document.addEventListener("DOMContentLoaded", updatePrice);
</script>
  <?php include 'includes/footer.php'; ?>
</body>
</html>
