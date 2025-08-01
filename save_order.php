<?php
include 'includes/db.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 📦 Получение данных
$bouquet    = $_POST['bouquet']    ?? '';
$price      = $_POST['price']      ?? 0;
$name       = $_POST['name']       ?? '';
$phone      = $_POST['phone']      ?? '';
$date       = $_POST['date']       ?? null;
$lat        = $_POST['lat']        ?? null;
$lng        = $_POST['lng']        ?? null;
$address    = $_POST['address']    ?? '';

$quantity   = $_POST['quantity']   ?? '';
$volume     = $_POST['volume']     ?? '';
$style      = $_POST['style']      ?? '';
$color      = $_POST['color']      ?? '';
$comment    = $_POST['comment']    ?? '';
$topper     = $_POST['topper']     ?? 'Нет';
$toy        = $_POST['toy']        ?? 'Нет';
$rose_type  = $_POST['rose_type']  ?? '';
$rose_color = $_POST['rose_color'] ?? '';

// 🔒 Экранирование
function escape($text) {
  return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 🧾 Сохраняем заказ в базу
$stmt = $pdo->prepare("
  INSERT INTO orders (
    bouquet, price, name, phone, date, lat, lng, address,
    quantity, volume, style, color, comment,
    topper, toy, rose_type, rose_color
  ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
  $bouquet, $price, $name, $phone, $date, $lat, $lng, $address,
  $quantity, $volume, $style, $color, $comment,
  $topper === 'Да' ? 1 : 0, $toy, $rose_type, $rose_color
]);

// 📝 Формируем Telegram-сообщение
$tgMessage  = "🛍 <b>Новый заказ</b>\n\n";
$tgMessage .= "🌸 <b>Букет:</b> " . escape($bouquet) . "\n";
$tgMessage .= "💰 <b>Цена:</b> " . escape($price) . " BYN\n";
$tgMessage .= "👤 <b>Имя:</b> " . escape($name) . "\n";
$tgMessage .= "📞 <b>Телефон:</b> " . escape($phone) . "\n";
$tgMessage .= "📅 <b>Дата доставки:</b> " . escape($date) . "\n";
$tgMessage .= "📍 <b>Адрес:</b> " . escape($address) . "\n\n";
$tgMessage .= "📦 <b>Параметры:</b>\n";

if ($quantity)   $tgMessage .= "• Кол-во: " . escape($quantity) . "\n";
if ($volume)     $tgMessage .= "• Пышность: " . escape($volume) . "\n";
if ($style)      $tgMessage .= "• Стиль: " . escape($style) . "\n";
if ($color)      $tgMessage .= "• Цвет: " . escape($color) . "\n";
if ($topper)     $tgMessage .= "• Топпер: " . escape($topper) . "\n";
if ($toy)        $tgMessage .= "• Игрушка: " . escape($toy) . "\n";
if ($rose_type)  $tgMessage .= "• Тип розы: " . escape($rose_type) . "\n";
if ($rose_color) $tgMessage .= "• Цвет розы: " . escape($rose_color) . "\n";
if ($comment)    $tgMessage .= "• Комментарий: " . escape($comment) . "\n";

// 📲 Отправка через cURL
function sendToTelegram($chat_id, $message) {
  $bot_token = '8343885525:AAHf3ZW9KJHaEE2IyxTtKbaEWGsYV2YfVAc';
  $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
  $data = [
    'chat_id' => $chat_id,
    'text' => $message,
    'parse_mode' => 'HTML'
  ];

  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_exec($ch);
  curl_close($ch);
}

// 👥 Отправка двум пользователям
sendToTelegram('5958238210', $tgMessage);
sendToTelegram('5127014612', $tgMessage);

// ⛳ Перенаправление
header("Location: order_success.php");
exit;
