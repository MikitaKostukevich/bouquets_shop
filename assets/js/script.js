function openOrderForm(title, price) {
  console.log("📦 Открытие формы заказа:", title, price);
  document.getElementById('selectedBouquetTitle').innerText = title;
  document.getElementById('bouquetInput').value = title;
  document.getElementById('priceInput').value = price;
  document.getElementById('orderFormWrapper').style.display = 'block';
  document.getElementById('orderFormWrapper').scrollIntoView({ behavior: 'smooth' });

  if (!window.leafletMapInitialized) {
    initMap();
    window.leafletMapInitialized = true;
  }
}

function closeOrderForm() {
  console.log("❌ Закрытие формы заказа");
  document.getElementById('orderFormWrapper').style.display = 'none';
}

function initMap() {
  console.log("🗺️ Инициализация карты...");
  let map = L.map('map').setView([53.9, 27.5667], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

  let marker;

  map.on('click', function(e) {
    const { lat, lng } = e.latlng;
    console.log("🖱️ Выбор координат:", lat, lng);

    if (marker) map.removeLayer(marker);
    marker = L.marker(e.latlng).addTo(map);

    document.getElementById('lat').value = lat;
    document.getElementById('lng').value = lng;

    const addressField = document.querySelector("input[name='address']");
    if (!addressField) {
      console.warn("⚠️ Поле адреса не найдено в DOM");
      return;
    }

    // 👁️ Показ прогресса (по желанию)
    addressField.value = "Определение адреса...";

    // 🔍 Обратное геокодирование через Nominatim
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`, {
      headers: {
        'User-Agent': 'flower-shop-order/1.0'
      }
    })
    .then(response => {
      console.log("🌐 Запрос к Nominatim выполнен");
      return response.json();
    })
    .then(data => {
      console.log("📍 Получен адрес:", data);
      const address = data.display_name || '';
      addressField.value = address;
    })
    .catch(error => {
      console.error("❌ Ошибка при получении адреса:", error);
      addressField.value = '';
    });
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
    if (response.ok) {
      document.getElementById("orderStatus").style.display = "block";
      document.getElementById("orderStatus").innerText = "✅ Заказ оформлен и уведомление отправлено!";
      form.reset();
    } else {
      document.getElementById("orderStatus").style.display = "block";
      document.getElementById("orderStatus").style.color = "#d03c3c";
      document.getElementById("orderStatus").innerText = "⚠️ Ошибка при оформлении заказа";
    }
  }).catch(error => {
    console.error("❌ Ошибка запроса:", error);
    document.getElementById("orderStatus").style.display = "block";
    document.getElementById("orderStatus").style.color = "#d03c3c";
    document.getElementById("orderStatus").innerText = "❌ Не удалось отправить заказ. Попробуйте позже.";
  });
});
