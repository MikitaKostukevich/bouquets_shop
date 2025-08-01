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
  <title>Покупатели</title>
  <link rel="stylesheet" href="../assets/css/styleAdmin.css">
    <script src="../assets/js/admin.js" defer></script>
</head>
<body>
  <?php include 'includes/admin_header.php'; ?>
  <h2>👥 Все покупатели</h2>
  <div style="margin: 15px 0; display: flex; gap: 10px;">
  <input type="text" id="customerSearch" placeholder="🔍 Найти по имени или номеру..." style="padding: 8px; border-radius: 6px; border: 1px solid #ccc; flex: 1;">
  <button onclick="exportCSV()" style="padding: 8px 16px; background-color: #5a2a58; color: #fff; border: none; border-radius: 6px;">📤 Экспорт CSV</button>
</div>

  <table class="orders-table">
    <thead>
      <tr>
        <th>Имя</th>
        <th>Телефон</th>
        <th>Последний заказ</th>
        <th>Всего заказов</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $pdo->query("
        SELECT name, phone, MAX(date) AS last_order, COUNT(*) AS total_orders
        FROM orders
        WHERE name IS NOT NULL AND phone IS NOT NULL
        GROUP BY name, phone
        ORDER BY last_order DESC
      ");
      while ($row = $stmt->fetch()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['last_order']}</td>
                <td>{$row['total_orders']}</td>
              </tr>";
      }
      ?>
    </tbody>
  </table>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("customerSearch");
  searchInput.addEventListener("input", () => {
    const query = searchInput.value.toLowerCase();
    document.querySelectorAll(".orders-table tbody tr").forEach(row => {
      const text = row.innerText.toLowerCase();
      row.style.display = text.includes(query) ? "" : "none";
    });
  });
});
function exportCSV() {
  const rows = document.querySelectorAll(".orders-table tr");
  let csv = [];

  rows.forEach(row => {
    let cols = Array.from(row.querySelectorAll("td, th")).map(cell => `"${cell.innerText.trim()}"`);
    csv.push(cols.join(","));
  });

  const blob = new Blob([csv.join("\n")], { type: "text/csv;charset=utf-8;" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "clients.csv";
  link.click();
}
  </script>
</body>
</html>
