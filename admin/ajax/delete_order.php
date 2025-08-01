<?php
include '../../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("DELETE FROM orders WHERE id=?");
$result = $stmt->execute([$data['id']]);

echo json_encode([
  'status' => $result ? 'success' : 'error',
  'message' => $result ? '🗑️ Заказ удалён' : '❌ Ошибка при удалении'
]);
