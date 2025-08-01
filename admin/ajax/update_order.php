<?php
include '../../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
  echo json_encode(['status' => 'error', 'message' => 'ID заказа не передан']);
  exit;
}

// ✅ Обновление заказа + параметры конструктора
$stmt = $pdo->prepare("
  UPDATE orders SET
    bouquet = ?,
    price = ?,
    name = ?,
    phone = ?,
    date = ?,
    address = ?,
    status = ?,
    quantity = ?,
    volume = ?,
    style = ?,
    color = ?,
    comment = ?,
    topper = ?,
    toy = ?,
    rose_type = ?,
    rose_color = ?
  WHERE id = ?
");

$result = $stmt->execute([
  $data['bouquet'],
  $data['price'],
  $data['name'],
  $data['phone'],
  $data['date'],
  $data['address'],
  $data['status'] ?? 'pending',
  $data['quantity'] ?? null,
  $data['volume'] ?? null,
  $data['style'] ?? null,
  $data['color'] ?? null,
  $data['comment'] ?? null,
  ($data['topper'] ?? 'Нет') === 'Да' ? 1 : 0,
  $data['toy'] ?? null,
  $data['rose_type'] ?? null,
  $data['rose_color'] ?? null,
  $data['id']
]);


echo json_encode([
  'status' => $result ? 'success' : 'error',
  'message' => $result ? '💾 Заказ обновлён успешно!' : '❌ Ошибка при обновлении заказа'
]);
