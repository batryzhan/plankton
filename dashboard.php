<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
checkAuth();

// Получаем данные пользователя
$userName = htmlspecialchars($_SESSION['user_name']);
$userId = $_SESSION['user_id'];

// Получаем последнюю заявку этого пользователя
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE name = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$userName]);
$lastCandidate = $stmt->fetch(PDO::FETCH_ASSOC);

// Декодируем логи ИИ, если они есть
if ($lastCandidate && !empty($lastCandidate['xai'])) {
    $lastCandidate['xai_data'] = json_decode($lastCandidate['xai'], true);
}

// Генерируем инициалы для сайдбара
$nameParts = explode(" ", $userName);
$initials = (count($nameParts) >= 2)
    ? mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1)
    : mb_substr($userName, 0, 2);
$initials = mb_strtoupper($initials);

// Флаг наличия данных для управления видимостью через CSS-класс (без инлайн-стилей)
$hasData = !empty($lastCandidate);

// Данные для карточки результата
$score = $lastCandidate['score'] ?? '--';
$status = $lastCandidate['status'] ?? 'pending';

if ($status === 'shortlisted')
    $stampText = 'ACCEPTED';
elseif ($status === 'rejected')
    $stampText = 'REJECTED';
else
    $stampText = 'IN PROGRESS';

$report = $lastCandidate['xai_data']['report'] ?? '';
$logs = $lastCandidate['xai_data']['logs'] ?? [];
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | Plankton Core</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/mobile_app.css">
    <meta name="theme-color" content="#111111">
</head>

<body>

    <!-- Push-уведомление -->
    <div id="push-note">
        <div style="font-size: 10px; opacity: 0.7; margin-bottom: 5px;">SYSTEM_ALERT</div>
        <div id="push-msg">ВАШИ РЕЗУЛЬТАТЫ ГОТОВЫ!</div>
    </div>

    <!-- Экран загрузки -->
    <div id="scanScreen">
        <div class="scan-line"></div>
        <div style="font-size: 80px; margin-bottom: 20px;">⚡</div>
        <h1 style="font-weight: 900; text-transform: uppercase; font-size: 32px;">Анализ Plankton Core...</h1>
        <p id="scanStatus" style="font-family: 'Space Mono'; margin-top: 15px;">ЗАГРУЗКА ВЕСОВ...</p>
    </div>

    <?php include 'templates/sidebar_candidate.php'; ?>

    <main>

        <!-- ТАБ 01: ФОРМА ПОДАЧИ -->
        <section id="view-app" class="content-view active">
            <h1 class="super-title">Подача Заявки<br>в Invision U</h1>

            <div class="card">
                <div class="card-header">Персональные Данные</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label>ФИО Кандидата</label>
                        <input type="text" id="candidateName" value="<?php echo $userName; ?>">
                    </div>
                    <div>
                        <label>Город</label>
                        <input type="text" id="candidateCity" placeholder="Кызылорда">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div>
                        <label>Резюме / CV</label>
                        <label for="cvFile" class="custom-file-upload">📎 Прикрепить CV</label>
                        <input id="cvFile" type="file" onchange="updateFileName(this, 'file-name')" />
                        <div id="file-name"
                            style="margin-top:10px; font-family:'Space Mono'; font-size:11px; color: var(--gray-medium);">
                            Файл не выбран</div>
                    </div>
                    <div>
                        <label>Видео-Визитка</label>
                        <label for="videoFile" class="custom-file-upload" style="border-color: #000;">📹 Загрузить
                            Видео</label>
                        <input id="videoFile" type="file" accept="video/*"
                            onchange="updateFileName(this, 'video-file-name')" />
                        <div id="video-file-name"
                            style="margin-top:10px; font-family:'Space Mono'; font-size:11px; color: var(--gray-medium);">
                            Видео не выбрано</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Ваше Эссе</div>
                <textarea id="candidateEssay"
                    placeholder="Опишите ваши планы и то, как технологии помогут их реализовать..."></textarea>
                <button class="submit-btn" onclick="startProcessing()">Отправить на скоринг</button>
            </div>
        </section>

        <!-- ТАБ 02: ГИД ПО УСПЕХУ -->
        <section id="view-guide" class="content-view">
            <h1 class="super-title">Инструкции по<br>прохождению</h1>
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

        <!-- ТАБ 03: МОЙ РЕЗУЛЬТАТ -->
        <!-- ТАБ 03: МОЙ РЕЗУЛЬТАТ -->
        <section id="view-status" class="content-view">
            <h1 class="super-title">Результат<br>анализа</h1>

            <?php if (!$hasData): ?>
                <div class="card">
                    <h2 style="text-align:center;">ДАННЫХ ПОКА НЕТ</h2>
                </div>
            <?php else: ?>
                <div id="results-data" class="results-grid <?php echo ($hasData ? 'visible' : ''); ?>">

                    <!-- ЛЕВАЯ КОЛОНКА -->
                    <div class="verdict-card">
                        <div class="verdict-header">OFFICIAL ADMISSION VERDICT</div>
                        <div class="verdict-body"
                            style="background: <?php echo ($lastCandidate['status'] === 'rejected' ? '#FF3B30' : 'var(--lime)'); ?>;">
                            <span class="verdict-label">Ваш итоговый балл:</span>
                            <div class="big-score"><?php echo $lastCandidate['score']; ?></div>
                            <div class="verdict-stamp <?php echo $lastCandidate['status']; ?>">
                                <?php
                                if ($lastCandidate['status'] === 'shortlisted')
                                    echo 'ACCEPTED';
                                elseif ($lastCandidate['status'] === 'rejected')
                                    echo 'REJECTED';
                                else
                                    echo 'IN PROGRESS';
                                ?>
                            </div>
                        </div>
                        <div class="verdict-footer">ID: PLNK-<?php echo $userId; ?> / 2024-CORE</div>
                    </div>

                    <!-- ПРАВАЯ КОЛОНКА (Исправленная) -->
                    <div class="analysis-card">
                        <div class="analysis-header">АНАЛИЗ ПОТЕНЦИАЛА</div>
                        <div class="analysis-content" id="console-content">
                            <?php
                            $xai = json_decode($lastCandidate['xai'], true);
                            $report = $xai['report'] ?? 'Анализ отсутствует.';
                            $logs = $xai['logs'] ?? [];
                            ?>

                            <!-- Текст отчета -->
                            <div class="report-text"
                                style="font-size:16px; line-height:1.6; margin-bottom:25px; color:#111;">
                                <?php echo nl2br(htmlspecialchars($report)); ?>
                            </div>

                            <!-- Технические логи -->
                            <div class="logs-section" style="border-top:2px solid #f0f0f0; padding-top:20px;">
                                <div
                                    style="font-family:'Space Mono'; font-size:10px; color:#aaa; margin-bottom:10px; text-transform:uppercase;">
                                    Technical Logs:</div>
                                <?php if (!empty($logs)):
                                    foreach ($logs as $log): ?>
                                        <div class="ai-log-line"
                                            style="font-family:'Space Mono'; font-size:12px; color:#666; margin-bottom:4px;">
                                            <span style="color:var(--lime);">●</span> <?php echo htmlspecialchars($log); ?>
                                        </div>
                                    <?php endforeach; else: ?>
                                    <div class="ai-log-line">No technical logs provided.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endif; ?>
    </main>

    <!-- ПЕРЕКЛЮЧАТЕЛИ ТАБОВ ДЛЯ МОБИЛОК (КАК В ПРИЛОЖЕНИИ) -->
    <nav class="mobile-nav">
        <a href="javascript:void(0)" id="mobile-btn-app" class="mobile-nav-item active" onclick="switchTab('app')">
            <svg viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>
            <span>АНКЕТА</span>
        </a>
        <a href="javascript:void(0)" id="mobile-btn-guide" class="mobile-nav-item" onclick="switchTab('guide')">
            <svg viewBox="0 0 24 24">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
            </svg>
            <span>ГИД</span>
        </a>
        <a href="javascript:void(0)" id="mobile-btn-status" class="mobile-nav-item" onclick="switchTab('status')">
            <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
                <line x1="16" y1="13" x2="8" y2="13" />
                <line x1="16" y1="17" x2="8" y2="17" />
                <circle cx="9" cy="9" r="1" />
            </svg>
            <span>БАЛЛ</span>
        </a>
        <a href="logout.php" class="mobile-nav-item">
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            <span>ВЫХОД</span>
        </a>
    </nav>

    <script>
        const lastCandidate = <?php echo json_encode($lastCandidate ?: null); ?>;
    </script>
    <script src="assets/js/dashboard.js"></script>
</body>

</html>