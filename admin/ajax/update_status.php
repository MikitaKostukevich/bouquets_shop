<?php
include '../includes/db.php';
$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
$result = $stmt->execute([$data['status'], $data['id']]);

echo json_encode(['status' => $result ? 'success' : 'error']);
