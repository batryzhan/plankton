<?php
require_once 'includes/db.php';
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Хэшируем пароль для безопасности
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Проверяем, не занят ли email
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkEmail->execute([$email]);

            if ($checkEmail->rowCount() > 0) {
                $error = "Этот Email уже используется в системе.";
            } else {
                // Вставляем нового сотрудника
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password]);

                // Создаем сессию
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;

                // Переходим в панель управления
                header("Location: dashboard.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Ошибка системы: " . $e->getMessage();
        }
    } else {
        $error = "Пожалуйста, заполните все поля формы.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация // Plankton</title>
    <link rel="stylesheet" href="assets/css/auth.css">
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
                    <span class="tag">AI Driven</span>
                    <span class="tag">XAI Transparency</span>
                </div>
                <h1>Найди <br><span style="color: var(--gray-medium)">будущих</span> <br>лидеров.</h1>
                <div class="mission-box">
                    Система Plankton помогает выявлять скрытые таланты, используя алгоритмы ИИ. Автоматизируем рутину
                    для вашей эффективности.
                </div>
            </div>

            <div class="auth-card">
                <h2>Регистрация</h2>

                <!-- Вывод ошибок если есть -->
                <?php if ($error): ?>
                    <div class="error-msg">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label>ФИО Сотрудника</label>
                        <input type="text" name="name" placeholder="Константин Константинопольский" required>
                    </div>
                    <div class="form-group">
                        <label>Рабочий Email</label>
                        <input type="email" name="email" placeholder="hr@indrive.com" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-submit">Создать аккаунт</button>
                </form>
                <div class="auth-footer">
                    Уже есть аккаунт? <a href="login.php">Войти</a>
                </div>
            </div>
        </main>
    </div>

</body>

</html>