<?php
require_once 'includes/db.php';
session_start();

$error = "";

// Обработка входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            // Ищем пользователя по Email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Проверяем существование пользователя и корректность пароля
            if ($user && password_verify($password, $user['password_hash'])) {
                // Успешный вход: создаем сессию
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];

                // Если админ - ведем в админку, иначе в дашборд
                if ($user['role'] === 'ADMIN') {
                    header("Location: admin_panel.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                $error = "Неверный Email или пароль.";
            }
        } catch (PDOException $e) {
            $error = "Ошибка системы: " . $e->getMessage();
        }
    } else {
        $error = "Пожалуйста, заполните все поля.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход // Plankton</title>
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="assets/css/mobile_app.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#111111">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
</head>

<body>

    <div class="container">
        <header>
            <a href="index.php" class="logo">Plankton</a>
            <a href="index.php" class="back-link">← На главную</a>
        </header>

        <main class="main-layout">
            <div class="info-side">
                <div>
                    <span class="tag">Selection Hub</span>
                    <span class="tag">Admin Panel</span>
                </div>
                <h1>С возвращением <br>в <span style="color: var(--gray-medium)">центр</span> <br>управления.</h1>
                <div class="mission-box">
                    Продолжайте отбор лучших кандидатов для inVision U. Все данные синхронизированы и готовы к анализу.
                </div>
            </div>

            <div class="auth-card">
                <h2>Вход</h2>

                <!-- Вывод ошибок -->
                <?php if ($error): ?>
                    <div class="error-msg">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label>Рабочий Email</label>
                        <input type="email" name="email" placeholder="batryzhan@plankton.com" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-submit">Войти в систему</button>
                </form>
                <div class="auth-footer">
                    Нет аккаунта? <a href="register.php">Регистрация</a>
                </div>
            </div>
        </main>
        <div class="decor-circle"></div>
    </div>

</body>

</html>