<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Контакты | Магазин букетов</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="/assets/images/favicon.jpg" type="image/png">
  <style>
    :root {
      --bg: linear-gradient(135deg, #e0f7f4 0%, #f5d0e6 100%);
      --accent: #32b39e;
      --accent-hover: #26a08c;
      --text-main: #4e3b4f;
      --shadow: rgba(0, 0, 0, 0.05);
    }

    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", "Segoe UI", sans-serif;
      background: var(--bg);
      color: var(--text-main);
    }

    h1, h2, h3 {
      text-align: center;
      color: var(--accent);
      margin-top: 30px;
    }

    header.site-header {
      background-color: #d4f2ed;
      padding: 20px 0;
      box-shadow: 0 2px 4px var(--shadow);
    }

    .logo {
      text-align: center;
      font-size: 28px;
      margin-bottom: 10px;
    }

    nav.main-nav ul {
      list-style: none;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      padding: 0;
      margin: 0;
    }

    nav.main-nav a {
      color: var(--accent);
      font-weight: bold;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background 0.3s ease;
    }

    nav.main-nav a:hover {
      background-color: #b8dfd8;
    }

    main {
      padding: 20px;
      max-width: 700px;
      margin: 0 auto;
    }

    .contact-links {
      background: var(--bg);
      color: var(--text-main);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px var(--shadow);
      text-align: center;
      margin-bottom: 30px;
    }

    .contact-links p {
      margin-bottom: 20px;
    }

    .contact-icons {
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    .contact-icons a {
      display: inline-block;
      width: 48px;
      height: 48px;
      transition: transform 0.3s ease;
    }

    .contact-icons a:hover {
      transform: scale(1.15);
    }

    .contact-icons img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 6px;
    }

    .contact-info {
      background: var(--bg);
      color: var(--text-main);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px var(--shadow);
      text-align: center;
    }

    .contact-info a {
      color: var(--accent);
      font-weight: bold;
      text-decoration: none;
    }

    .contact-info a:hover {
      text-decoration: underline;
    }
.site-footer {
  background-color: #e4f3f1;
  color: #555;
  text-align: center;
  padding: 20px;
  font-size: 0.875rem;
  border-top: 1px solid #cce5e2;
}

    @media screen and (max-width: 480px) {
      nav.main-nav ul {
        flex-direction: column;
         align-items: center;
        gap: 10px;
      }

      .contact-icons a {
        width: 36px;
        height: 36px;
      }

      .logo {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">🌷 Магазин ручных букетов из лент 💐</h1>
      <nav class="main-nav">
        <ul>
          <li><a href="index.php">Главная</a></li>
          <li><a href="constructor.php">Конструктор</a></li>
          <li><a href="contacts.php">Контакты</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <h2>Свяжитесь с нами</h2>

    <section class="contact-links">
      <p>Мы всегда на связи — напишите нам, чтобы узнать больше или сделать заказ 🌷</p>
      <div class="contact-icons">
        <a href="https://www.instagram.com/buke.tlenta" target="_blank" title="Instagram">
          <img src="/assets/images/instagram.png" alt="Instagram">
        </a>
        <a href="https://t.me/buketlentaby" target="_blank" title="Telegram">
          <img src="/assets/images/telegram.png" alt="Telegram">
        </a>
      </div>
    </section>

    <section class="contact-info">
      <h3>Другие способы связи</h3>
      <p><strong>Email:</strong> <a href="mailto:buketlenta@gmail.com">buketlenta@gmail.com</a></p>
      <p><strong>Телефон:</strong> <a href="tel:+375291234567">+375 33 333-11-12</a></p>
      <p><strong>Рабочее время:</strong> Пн–Вс, 9:00–22:00</p>
    </section>
  </main>
</body>
<footer class="site-footer">
  <p>© <?php echo date('Y'); ?> <b> Букеты из ленты </b> • Все букеты создаются вручную с любовью 🎀</p>
</footer>

</html>
