<?php
include '../includes/db.php';
include '../includes/auth.php';

$action = $_POST['action'];
if ($_COOKIE['admin_auth'] !== 'true') {
  http_response_code(403);
  exit('⛔ Доступ запрещён');
}

if ($action === 'add') {
  $title = $_POST['title'];
  $description = $_POST['description'] ?? '';
  $price = $_POST['price'];
  $tags = $_POST['tags'] ?? '';
  $fileName = '';

  if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] === UPLOAD_ERR_OK) {
    $tmpPath = $_FILES['imageFile']['tmp_name'];
    $originalName = basename($_FILES['imageFile']['name']);
    $targetDir = '../assets/images/';
    $targetPath = $targetDir . $originalName;

    if (move_uploaded_file($tmpPath, $targetPath)) {
      $fileName = $originalName;
    }
  }

  $stmt = $pdo->prepare("INSERT INTO bouquets (title, description, price, image, tags) VALUES (?, ?, ?, ?, ?)");
  $stmt->execute([$title, $description, $price, $fileName, $tags]);
}



if ($action === 'update') {
  $title = $_POST['title'];
  $description = $_POST['description'] ?? '';
  $price = $_POST['price'];
  $image = $_POST['image'] ?? '';
  $tags = $_POST['tags'] ?? '';
  $id = $_POST['id'];

$stmt = $pdo->prepare("UPDATE bouquets SET title=?, description=?, price=?, image=?, tags=? WHERE id=?");
$stmt->execute([$title, $description, $price, $image, $tags, $id]);

}


if ($action === 'delete') {
  $stmt = $pdo->prepare("DELETE FROM bouquets WHERE id=?");
  $stmt->execute([$_POST['id']]);
}
