<?php
/**
 * Plankton Core API
 * Decentrathon 5.0 | Admissions Audit
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/gemini.php';

header('Content-Type: application/json');

// --- 1. ПОЛУЧЕНИЕ ДАННЫХ ---
// Работает и с обычными формами (FormData), и с JSON запросами
if (!empty($_POST)) {
    $data = $_POST;
} else {
    $data = json_decode(file_get_contents('php://input'), true);
}

if (!$data) {
    echo json_encode(['ok' => false, 'error' => 'No data provided']);
    exit();
}

$action = $data['action'] ?? '';

// --- 2. ЭКШН: ПОДАЧА ЗАЯВКИ ---
if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
        exit();
    }

    $name  = trim($data['name']  ?? '');
    $city  = trim($data['city']  ?? '');
    $essay = trim($data['essay'] ?? '');

    if (!$name || !$city || !$essay) {
        echo json_encode(['ok' => false, 'error' => 'Please fill Name, City and Essay']);
        exit();
    }

    $gemini = new GeminiService();

    try {
        // Запрос к нейросети (только текст, без видео)
        $ai = $gemini->analyzeCandidate($name, $city, $essay);

        // --- ЛОГИКА ПРОВЕРКИ НА КОРРЕКТНОСТЬ (FRAUD CHECK) ---
        $finalStatus = 'pending';
        $reportText  = $ai['report'] ?? 'Analysis complete.';
        $finalScore  = (float)($ai['score'] ?? 0);

        // Если ИИ пометил проверку как FALSE (например, имя "erg")
        if (isset($ai['consistency_pass']) && $ai['consistency_pass'] === false) {
            $finalStatus = 'rejected';
            $finalScore  = 0.0;
            $reportText  = "SYSTEM ALERT: Identity Mismatch. The name/city provided ('$name'/'$city') appears to be gibberish or does not match the essay narrative. " . ($ai['rejection_reason'] ?? '');
        }

        // --- ЗАЩИТА ОТ ОШИБКИ SQL 1406 (Data too long) ---
        // Принудительно обрезаем строки до размеров колонок в БД
        $cleanTrajectory = mb_substr($ai['trajectory'] ?? 'N/A', 0, 50);
        $cleanTag        = mb_substr($ai['tag'] ?? 'Candidate', 0, 50);
        $cleanImpact     = mb_substr($ai['social_impact'] ?? '', 0, 255);

        $xai_data = [
            'logs'   => $ai['xai'] ?? [],
            'report' => $reportText
        ];

        // --- 3. СОХРАНЕНИЕ В БАЗУ ДАННЫХ ---
        // Видео пропускаем (пустая строка), так как работаем только с текстом
        $stmt = $pdo->prepare("INSERT INTO candidates 
            (name, city, video_url, score, trajectory, authenticity, social_impact, essay, xai, tag, status) 
            VALUES (?, ?, '', ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $name,
            $city,
            $finalScore,
            $cleanTrajectory,
            (int)($ai['authenticity'] ?? 0),
            $cleanImpact,
            $essay,
            json_encode($xai_data),
            $cleanTag,
            $finalStatus
        ]);

        $candidateId = $pdo->lastInsertId();

        // --- 4. ОТВЕТ ФРОНТЕНДУ ---
        echo json_encode([
            'ok'        => true,
            'id'        => $candidateId,
            'status'    => $finalStatus,
            'score'     => $finalScore,
            'reasoning' => $reportText,
            'xai'       => $ai['xai'] ?? []
        ]);

    } catch (Exception $e) {
        // Обработка ошибок API Gemini
        echo json_encode(['ok' => false, 'error' => "AI Engine Error: " . $e->getMessage()]);
    }
    exit();
}

// --- 5. ЭКШН: ОБНОВЛЕНИЕ СТАТУСА (ДЛЯ АДМИНКИ) ---
if ($action === 'update_status') {
    if (!isAdmin()) {
        echo json_encode(['ok' => false, 'error' => 'Forbidden']);
        exit();
    }

    $id     = (int)($data['id'] ?? 0);
    $status = $data['status'] ?? '';

    if ($id && in_array($status, ['pending', 'shortlisted', 'rejected'])) {
        $stmt = $pdo->prepare("UPDATE candidates SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Invalid ID or status']);
    }
    exit();
}

// Если экшн не распознан
echo json_encode(['ok' => false, 'error' => 'Unknown action: ' . $action]);