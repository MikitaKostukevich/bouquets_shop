<?php
include '../includes/db.php';
include '../includes/auth.php';
if ($_COOKIE['admin_auth'] !== 'true') {
  http_response_code(403);
  exit('⛔ Доступ запрещён');
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Лог заказов</title>
  <link rel="stylesheet" href="../assets/css/styleAdmin.css">
  <script src="../assets/js/admin.js" defer></script>
  <style>
    .orders-table tr.done {
      background-color: #e1f6e4;
    }
  </style>
</head>
<body>
  <?php include 'includes/admin_header.php'; ?>

  <h2>📦 Все заказы</h2>

  <?php
  // Статистика
  $total = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
  $completed = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'done'")->fetchColumn();
  $pending = $total - $completed;

  echo "<div style='margin-bottom:15px; font-weight:bold; color:#5a2a58;'>
    Всего заказов: $total &nbsp;&nbsp;|&nbsp;&nbsp; ✅ Выполнено: $completed &nbsp;&nbsp;|&nbsp;&nbsp; ⏳ В работе: $pending
  </div>";
  ?>
<div style="margin: 20px 0; display: flex; gap: 10px;">
  <input type="text" id="orderSearch" placeholder="🔍 Поиск по заказам..." style="padding: 8px; border-radius: 6px; border: 1px solid #ccc; flex: 1;">
  <button onclick="clearOrderSearch()" style="padding: 8px 16px; background-color: #aaa; color: #fff; border: none; border-radius: 6px;">🗙 Сброс</button>
</div>

  <table class="orders-table">
    <thead>
      <tr>
        <th>Статус</th>
        <th>Букет</th>
        <th>Цена</th>
        <th>Имя</th>
        <th>Телефон</th>
        <th>Дата доставки</th>
        <th>Координаты</th>
        <th>Адрес</th>
        <th>Создан</th>
        <th>Количество</th>
<th>Пышность</th>
<th>Оформление</th>
<th>Цвет оформления</th>
<th>Топпер</th>
<th>Игрушка</th>
<th>Тип розы</th>
<th>Цвет розы</th>
<th>Комментарий</th>
<th>Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
      while ($order = $stmt->fetch()) {
        $statusChecked = isset($order['status']) && $order['status'] === 'done' ? 'checked' : '';
        $rowClass = isset($order['status']) && $order['status'] === 'done' ? 'done' : '';
        echo "<tr data-id='{$order['id']}' class='{$rowClass}'>
                <td><input type='checkbox' class='status-toggle' {$statusChecked}> Выполнен </td>
                <td><input type='text' value='{$order['bouquet']}' class='bouquet-input'></td>
                <td><input type='text' value='{$order['price']}' class='price-input'></td>
                <td><input type='text' value='{$order['name']}' class='name-input'></td>
                <td><input type='text' value='{$order['phone']}' class='phone-input'></td>
                <td><input type='date' value='{$order['date']}' class='date-input'></td>
                <td>{$order['lat']}, {$order['lng']}</td>
                <td><input type='text' value=\"{$order['address']}\" class='address-input'></td>
                <td>{$order['created_at']}</td>
                <td><input type='number' value='{$order['quantity']}' class='quantity-input' min='1'></td>
<td><input type='text' value='{$order['volume']}' class='volume-input'></td>
<td><input type='text' value='{$order['style']}' class='style-input'></td>
<td><input type='text' value='{$order['color']}' class='color-input'></td>
<td><input type='text' value='" . ($order['topper'] ? "Да" : "Нет") . "' class='topper-input'></td>
<td><input type='text' value='{$order['toy']}' class='toy-input'></td>
<td><input type='text' value='{$order['rose_type']}' class='rose-type-input'></td>
<td><input type='text' value='{$order['rose_color']}' class='rose-color-input'></td>

<td><textarea class='comment-input'>{$order['comment']}</textarea></td>
                <td>
                  <button onclick='updateOrder({$order['id']})'>💾</button>
                  <button onclick='deleteOrder({$order['id']})'>🗑️</button>
                </td>
              </tr>";
      }
      ?>
    </tbody>
  </table>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("orderSearch");

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.toLowerCase();
    document.querySelectorAll(".orders-table tbody tr").forEach(row => {
      const text = row.innerText.toLowerCase();
      row.style.display = text.includes(query) ? "" : "none";
    });
  });
});

function clearOrderSearch() {
  const input = document.getElementById("orderSearch");
  input.value = "";
  input.dispatchEvent(new Event("input"));
}
</script>

</body>
</html>
