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
  <title>Админ-панель: Каталог букетов</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/styleAdmin.css">
  <script src="../assets/js/admin.js" defer></script>
</head>
<body>
<?php include 'includes/admin_header.php'; ?>

  <h2>Каталог букетов (Админ-панель)</h2>

  <!-- Форма добавления -->
  <form id="addForm" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Название" required>
    <textarea name="description" placeholder="Описание"></textarea>
    <input type="text" name="price" placeholder="Цена" required>

    <div id="dropZone" class="drop-zone">
      Перетащи изображение сюда или нажми для выбора
      <input type="file" id="imageUpload" name="imageFile" hidden>
    </div>
    <input type="text" name="image" id="imageName" placeholder="Имя файла" readonly>

    <div id="previewContainer" style="display:none;" class="image-preview">
      <img id="previewImage" src="" alt="Превью изображения" style="max-height:100px;">
    </div>

    <input type="text" name="tags" placeholder="Теги (через запятую)">
    <button type="submit">➕ Добавить</button>
  </form>
<div style="margin: 20px 0; display: flex; gap: 10px;">
  <input type="text" id="bouquetSearch" placeholder="🔍 Поиск по букетам..." style="padding: 8px; border-radius: 6px; border: 1px solid #ccc; flex: 1;">
  <button onclick="clearBouquetSearch()" style="padding: 8px 16px; background-color: #aaa; color: #fff; border: none; border-radius: 6px;">🗙 Сброс</button>
</div>

  <!-- Вывод каталога -->
<div id="catalog">
<?php
$stmt = $pdo->query("SELECT * FROM bouquets");
while ($row = $stmt->fetch()) {
  echo "<div class='card' data-id='{$row['id']}'>
          <input type='text' value='{$row['title']}' class='title-input' placeholder='Название'>
          
          <textarea class='description-input' placeholder='Описание'>{$row['description']}</textarea>

          <input type='text' value='{$row['price']}' class='price-input' placeholder='Цена'>

          <div class='image-block'>
            <img src='../assets/images/{$row['image']}' alt='Превью' class='thumb' onclick='triggerImageUpload({$row['id']})'>
            <input type='file' class='image-upload' data-id='{$row['id']}' onchange='handleImageChange(event, {$row['id']})' hidden>
            <input type='text' value='{$row['image']}' class='image-name' readonly>
          </div>

          <input type='text' value='{$row['tags']}' class='tags-input' placeholder='Теги'>

          <button onclick='updateBouquet({$row['id']})'>💾 Сохранить</button>
          <button onclick='deleteBouquet({$row['id']})'>🗑️ Удалить</button>
        </div>";
}
?>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("bouquetSearch");

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.toLowerCase();
    document.querySelectorAll("#catalog .card").forEach(card => {
      const title = card.querySelector(".title-input")?.value.toLowerCase() || "";
      const description = card.querySelector(".description-input")?.value.toLowerCase() || "";
      const price = card.querySelector(".price-input")?.value.toLowerCase() || "";
      const tags = card.querySelector(".tags-input")?.value.toLowerCase() || "";

      const fullText = [title, description, price, tags].join(" ");
      card.style.display = fullText.includes(query) ? "" : "none";
    });
  });
});

function clearBouquetSearch() {
  const input = document.getElementById("bouquetSearch");
  input.value = "";
  input.dispatchEvent(new Event("input"));
}
</script>

</body>
</html>
