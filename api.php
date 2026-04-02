<?php
/* api.php - Plankton Core Engine */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/gemini.php';

header('Content-Type: application/json; charset=utf-8');

// Получаем JSON данные из тела запроса (fetch)
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

// Если JSON не пришел, проверяем обычный $_POST (на всякий случай)
if (!$data) {
    $data = $_POST;
}

if (!$data || empty($data)) {
    echo json_encode(['ok' => false, 'error' => 'Данные не получены сервером (пустой запрос)']);
    exit();
}

$action = $data['action'] ?? '';

// --- ДЕЙСТВИЕ: ПОДАЧА ЗАЯВКИ ---
if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['ok' => false, 'error' => 'Ошибка авторизации. Перезайдите в систему.']);
        exit();
    }

    $name = trim($data['name'] ?? '');
    $city = trim($data['city'] ?? '');
    $essay = trim($data['essay'] ?? '');

    if (!$name || !$essay) {
        echo json_encode(['ok' => false, 'error' => 'Пожалуйста, заполните Имя и Эссе.']);
        exit();
    }

    try {
        $gemini = new GeminiService();
        $ai = $gemini->analyzeCandidate($name, $city, $essay);

        if (!$ai) throw new Exception("ИИ не вернул ответ. Проверьте соединение с API.");

        // --- ЛОГИКА СТАТУСА ---
        $finalScore = (float)($ai['score'] ?? 0.0);
        
        // Согласно вашему требованию: ВСЕГДА ПИШЕМ 'pending'
        $finalStatus = 'pending'; 
        
        $reportText = $ai['report'] ?? 'Анализ завершен. Ожидайте вердикта администрации.';

        // Подготовка данных XAI
        $xai_data = [
            'logs' => $ai['xai'] ?? [],
            'report' => $reportText,
            'authenticity' => $ai['authenticity'] ?? '0'
        ];

        // Сохранение в базу данных
        $stmt = $pdo->prepare("INSERT INTO candidates 
            (name, city, score, trajectory, authenticity, social_impact, essay, xai, tag, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $name,
            $city,
            $finalScore,
            mb_substr($ai['trajectory'] ?? 'Standard', 0, 100),
            (string)($ai['authenticity'] ?? '0'),
            mb_substr($ai['social_impact'] ?? '', 0, 255),
            $essay,
            json_encode($xai_data, JSON_UNESCAPED_UNICODE),
            mb_substr($ai['tag'] ?? 'Candidate', 0, 50),
            $finalStatus
        ]);

        // Возвращаем результат фронтенду
        echo json_encode([
            'ok' => true,
            'id' => $pdo->lastInsertId(),
            'score' => $finalScore,
            'status' => $finalStatus,
            'xai' => $xai_data
        ]);

    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'error' => 'Ошибка AI или базы: ' . $e->getMessage()]);
    }
    exit();
}

// --- ДЕЙСТВИЕ: ОБНОВЛЕНИЕ СТАТУСА (ДЛЯ АДМИН ПАНЕЛИ) ---
if ($action === 'update_status') {
    if (!isAdmin()) {
        echo json_encode(['ok' => false, 'error' => 'Доступ запрещен.']);
        exit();
    }

    $id = (int)($data['id'] ?? 0);
    $newStatus = $data['status'] ?? '';
    $allowed = ['pending', 'shortlisted', 'rejected'];

    if ($id && in_array($newStatus, $allowed)) {
        $stmt = $pdo->prepare("UPDATE candidates SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $id]);
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Некорректный ID или статус']);
    }
    exit();
}

echo json_encode(['ok' => false, 'error' => 'Действие не распознано: ' . $action]);