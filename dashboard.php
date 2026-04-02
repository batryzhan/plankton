<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
checkAuth();

// Получаем имя пользователя из сессии
$userName = htmlspecialchars($_SESSION['user_name']);
$userId = $_SESSION['user_id'];

// Get last submission
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE name = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$userName]);
$lastCandidate = $stmt->fetch(PDO::FETCH_ASSOC);
if ($lastCandidate) {
    $lastCandidate['xai'] = json_decode($lastCandidate['xai'] ?? '[]', true);
}

// Генерируем инициалы
$nameParts = explode(" ", $userName);
$initials = (count($nameParts) >= 2)
    ? mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1)
    : mb_substr($userName, 0, 2);
$initials = mb_strtoupper($initials);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | Plankton Core</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/mobile_app.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#111111">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
</head>

<body>
    <!-- Push Notification -->
    <div id="push-note">
        <div style="font-size: 10px; opacity: 0.7; margin-bottom: 5px;">SYSTEM_ALERT</div>
        <div id="push-msg">ВАШИ РЕЗУЛЬТАТЫ ГОТОВЫ!</div>
    </div>

    <!-- Экран загрузки -->
    <div id="scanScreen">
        <div class="scan-line"></div>
        <div style="font-size: 80px; margin-bottom: 20px;">⚡</div>
        <h1 style="font-weight: 900; text-transform: uppercase; font-size: 32px;">Анализ Plankton Core...</h1>
        <p id="scanStatus" style="font-family: 'Space Mono'; margin-top: 15px;">ЗАГРУЗКА ВЕСОВ НЕЙРОСЕТИ...</p>
    </div>

    <?php include 'templates/sidebar_candidate.php'; ?>

    <main>
        <!-- ТАБ 1: ФОРМА -->
        <section id="view-app" class="content-view active">
            <h1 class="super-title">Подача Заявки<br>в Invision U</h1>
            <div class="card">
                <div class="card-header">Персональные Данные</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label>ФИО Кандидата</label>
                        <!-- Автоподстановка имени из сессии -->
                        <input type="text" id="candidateName" value="<?php echo $userName; ?>">
                    </div>
                    <div>
                        <label>Город</label>
                        <input type="text" placeholder="Кызылорда">
                    </div>
                </div>
                <label>Резюме / CV</label>
                <label for="cvFile" class="custom-file-upload">📎 Прикрепить файл CV</label>
                <input id="cvFile" type="file" onchange="updateFileName(this)" />
                <div id="file-name"
                    style="margin-top:10px; font-family:'Space Mono'; font-size:11px; color: var(--gray-medium);">Файл
                    не выбран</div>
            </div>

            <div class="card">
                <div class="card-header">Ваше Эссе</div>
                <textarea placeholder="Опишите ваши планы и то, как технологии помогут их реализовать..."></textarea>
                <button class="submit-btn" onclick="startProcessing()">Отправить на скоринг</button>
            </div>
        </section>

        <!-- ТАБ 2: ГИД -->
        <section id="view-guide" class="content-view">
            <h1 class="super-title">Инструкции по<br>прохождению.</h1>
            <div class="guide-grid">
                <div class="guide-item">
                    <div class="photo-mock">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=400"
                            alt="Authenticity">
                    </div>
                    <h3>Аутентичность</h3>
                    <p style="font-size: 14px; color: var(--gray-medium); line-height: 1.5;">ИИ отлавливает паттерны
                        GPT. Нам важна ваша личность, а не идеальные запятые.</p>
                </div>
                <div class="guide-item">
                    <div class="photo-mock">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=400" alt="Impact">
                    </div>
                    <h3>Локальный Impact</h3>
                    <p style="font-size: 14px; color: var(--gray-medium); line-height: 1.5;">Чем ближе ваша цель к
                        реальным проблемам города, тем выше балл влияния.</p>
                </div>
                <div class="guide-item">
                    <div class="photo-mock">
                        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=400"
                            alt="Trajectory">
                    </div>
                    <h3>Траектория</h3>
                    <p style="font-size: 14px; color: var(--gray-medium); line-height: 1.5;">Мы смотрим на разрыв между
                        "Вчера" и "Сегодня". Нам важен ваш потенциал.</p>
                </div>
            </div>
        </section>

        <!-- ТАБ 3: РЕЗУЛЬТАТ -->
        <section id="view-status" class="content-view">
            <h1 class="super-title">Результаты<br>Скоринга.</h1>
            <div id="no-data" class="card" style="text-align: center; padding: 60px;">
                <div style="font-size: 50px;">🌫️</div>
                <h2 style="margin-top: 20px;">ДАННЫХ ПОКА НЕТ</h2>
                <p style="color: var(--gray-medium);">Сначала отправьте заявку в разделе 01.</p>
            </div>

            <div id="results-data" style="display: none;" class="res-grid">
                <div class="score-box">
                    <div style="font-family: 'Space Mono'; font-size:12px; font-weight: 700;">FINAL_ADMISSIONS_SCORE
                    </div>
                    <div class="score-num" id="finalScore"><?php echo $lastCandidate['score'] ?? '--'; ?></div>
                    <div id="statusBadge"
                        class="status-badge-res status-<?php echo $lastCandidate['status'] ?? 'pending'; ?>">
                        <?php echo strtoupper($lastCandidate['status'] ?? 'PENDING'); ?>
                    </div>
                </div>
                <div class="xai-console">
                    <div style="border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 15px;">[XAI_LOGS]:
                        VERDICT</div>
                    <div style="margin-bottom: 10px; color: #888;">> Analyzing growth CV for
                        <?php echo $userName; ?>...
                    </div>
                    <div style="margin-bottom: 10px;">> Authenticity: 98% (Human detected)</div>
                    <div style="margin-bottom: 10px;">> Social Impact: High</div>
                    <div style="margin-bottom: 10px; color: var(--white);">> Recommendation: PROCEED TO INTERVIEW</div>
                </div>
            </div>
        </section>
    </main>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-nav">
        <a href="#" class="mobile-nav-item active" onclick="switchTab('app'); updateMobileActive(this)">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>HOME</span>
        </a>
        <a href="#" class="mobile-nav-item" onclick="switchTab('guide'); updateMobileActive(this)">
            <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
            <span>GUIDE</span>
        </a>
        <a href="#" class="mobile-nav-item" onclick="switchTab('status'); updateMobileActive(this)">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>STATUS</span>
        </a>
        <a href="logout.php" class="mobile-nav-item">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            <span>EXIT</span>
        </a>
    </nav>

    <script>
        function updateMobileActive(el) {
            document.querySelectorAll('.mobile-nav-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');
        }
        // Pass last submission data to JS if exists
        const lastCandidate = <?php echo json_encode($lastCandidate); ?>;
    </script>
    <script src="assets/js/dashboard.js"></script>
</body>

</html>