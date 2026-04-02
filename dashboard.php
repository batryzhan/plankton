<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
checkAuth();

$userName = htmlspecialchars($_SESSION['user_name']);
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM candidates WHERE name = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$userName]);
$lastCandidate = $stmt->fetch(PDO::FETCH_ASSOC);
if ($lastCandidate) {
    $lastCandidate['xai'] = json_decode($lastCandidate['xai'] ?? '[]', true);
}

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
    <meta name="theme-color" content="#111111">
</head>
<body>
    <div id="push-note">
        <div style="font-size: 10px; opacity: 0.7; margin-bottom: 5px;">SYSTEM_ALERT</div>
        <div id="push-msg">ВАШИ РЕЗУЛЬТАТЫ ГОТОВЫ!</div>
    </div>

    <div id="scanScreen">
        <div class="scan-line"></div>
        <div style="font-size: 80px; margin-bottom: 20px;">⚡</div>
        <h1 style="font-weight: 900; text-transform: uppercase; font-size: 32px;">Анализ Plankton Core...</h1>
        <p id="scanStatus" style="font-family: 'Space Mono'; margin-top: 15px;">ЗАГРУЗКА ВЕСОВ...</p>
    </div>

    <?php include 'templates/sidebar_candidate.php'; ?>

    <main>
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
                    <!-- CV Upload -->
                    <div>
                        <label>Резюме / CV</label>
                        <label for="cvFile" class="custom-file-upload">📎 Прикрепить CV</label>
                        <input id="cvFile" type="file" onchange="updateFileName(this, 'file-name')" />
                        <div id="file-name" style="margin-top:10px; font-family:'Space Mono'; font-size:11px; color: var(--gray-medium);">Файл не выбран</div>
                    </div>
                    <!-- Video Upload -->
                    <div>
                        <label>Видео-Визитка</label>
                        <label for="videoFile" class="custom-file-upload" style="border-color: #000;">📹 Загрузить Видео</label>
                        <input id="videoFile" type="file" accept="video/*" onchange="updateFileName(this, 'video-file-name')" />
                        <div id="video-file-name" style="margin-top:10px; font-family:'Space Mono'; font-size:11px; color: var(--gray-medium);">Видео не выбрано</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Ваше Эссе</div>
                <textarea id="candidateEssay" placeholder="Опишите ваши планы и то, как технологии помогут их реализовать..."></textarea>
                <button class="submit-btn" onclick="startProcessing()">Отправить на скоринг</button>
            </div>
        </section>

        <!-- Other sections (Guide, Status) remain exactly the same as your original -->
        <section id="view-guide" class="content-view">...</section>
        <section id="view-status" class="content-view">...</section>
    </main>

    <script>
        const lastCandidate = <?php echo json_encode($lastCandidate); ?>;
    </script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>