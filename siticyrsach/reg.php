<?php
require_once 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($name))     $errors[] = "Укажите имя";
    if (empty($email))    $errors[] = "Укажите email";
    if (empty($phone))    $errors[] = "Укажите телефон";
    if (empty($password)) $errors[] = "Укажите пароль";

    if (empty($errors)) {
    
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким email уже зарегистрирован";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, phone, password, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $email,$phone, $hash]);

            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Гид Сити Центр</title>
    <link rel="stylesheet" href="reg.css">
</head>
<body>
    <header>
        <div classs="logo-container">
            <a href="index.html"><img src="logo.webp" alt="logo" class="logo"></a>
            <a href="index.html"><span class="logo-text">Гид Сити Центр</span></a>
            <button class="button"> <a href="avtoriz.php">Авторизация</a></button>
            <button class="button"> <a href="reg.php">Регистрация</a></button>
            <button class="form"> <a href="kontakt.html">Контакты</a></button>
            <button class="form"> <a href="onas.html">О нас</a></button>
            <button class="form"> <a href="novosti.html">Новости</a></button>
            <button class="form"> <a href="events.html">Мероприятия</a></button>
        </div>
    </header>
    <div class="container">
        <h2>Регистрация</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Ваше имя</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Электронная почта</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" placeholder="+7 (___) ___-__-__">
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            <a href="#" type="submit" class="submit-btn">Отправить</a>
            <p style="margin-top: 20px; text-align: center;">Есть аккаунт?<a href="avtoriz.html"> Войдите сейчас!</a></p>
        </form>
    </div>
    <footer class="absolute-footer">
    <div class="absolute-wrapper">
        <div class="footer-row">
            <div class="footer-item">
                <strong>КОНТАКТЫ</strong><br>
                +7 (4236) 62-39-99 офис<br>
                +7 (4236) 62-42-22 офис<br>
                +7 (4236) 70-19-19 администратор<br>
                г. Находка ул. Проспект Мира, д.65<br>
                info.citycenter@mail.ru
            </div>
            
            <div class="footer-item">
                <strong>СОЦИАЛЬНЫЕ СЕТИ</strong><br>
                <a href="https://vk.com/citycentr_nhk" target="_blank" class="social-icon" aria-label="ВКонтакте">VK</a>
                <a href="https://t.me/citycentr_nhk" target="_blank" class="social-icon" aria-label="Telegram">TG</a>
                <a href="https://rutube.ru/channel/44262034/" target="_blank" class="social-icon" aria-label="Rutube">R</a>
            </div>
            
            <div class="footer-item">
                <strong>ЮРИДИЧЕСКАЯ ИНФОРМАЦИЯ</strong><br>
                ИП БАБЕНКО ОЛЕГ НИКОЛАЕВИЧ<br>
                ИНН: 123456789012<br>
                ОГРНИП: 123456789012345
            </div>
        </div>
        <div class="footer-row bottom-row">
            <div class="copyright">
                © 2026 Гид Сити Центр. Все права защищены.
            </div>
        </div>
    </div>
</footer>
</body>
</html>