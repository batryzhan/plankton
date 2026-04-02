<?php
/**
 * analyze_job.php — фоновый воркер AI анализа
 * Запускается через exec() из api.php
 * Использование: php analyze_job.php <candidate_id>
 */

// CLI-only
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

$candidateId = (int)($argv[1] ?? 0);
if (!$candidateId) {
    error_log("[analyze_job] Не передан candidate_id");
    exit(1);
}

define('BASE_DIR', __DIR__);
require_once BASE_DIR . '/includes/db.php';
require_once BASE_DIR . '/includes/gemini.php';

error_log("[analyze_job] Старт анализа кандидата #$candidateId");

// 1. Получаем данные из БД
try {
    $stmt = $pdo->prepare("SELECT * FROM candidates WHERE id = ? LIMIT 1");
    $stmt->execute([$candidateId]);
    $candidate = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("[analyze_job] DB error при получении кандидата: " . $e->getMessage());
    exit(1);
}

if (!$candidate) {
    error_log("[analyze_job] Кандидат #$candidateId не найден");
    exit(1);
}

// Уже не в статусе processing — кто-то уже обработал
if ($candidate['status'] !== 'processing') {
    error_log("[analyze_job] Кандидат #$candidateId уже имеет статус: {$candidate['status']}");
    exit(0);
}

// 2. Запускаем AI анализ
$gemini = new GeminiService();

try {
    $videoPath = $candidate['video_url']
        ? BASE_DIR . '/' . $candidate['video_url']
        : '';

    $t0 = microtime(true);
    $ai = $gemini->analyzeCandidate(
        $candidate['name'],
        $candidate['city'],
        $candidate['essay'],
        $videoPath
    );
    $elapsed = round(microtime(true) - $t0, 2);
    error_log("[analyze_job] Gemini ответил за {$elapsed}s для кандидата #$candidateId");

    // 3. Сохраняем результат в БД
    $score        = (float) ($ai['score']         ?? 0);
    $authenticity = (int)   ($ai['authenticity']  ?? 0);
    $trajectory   = substr($ai['trajectory']      ?? 'Standard', 0, 50);
    $tag          = substr($ai['tag']              ?? 'Candidate', 0, 50);
    $socialImpact = substr($ai['social_impact']   ?? '', 0, 255);

    $xai_data = [
        'logs'         => $ai['xai']    ?? [],
        'report'       => $ai['report'] ?? '',
        'authenticity' => $authenticity,
    ];

    $stmt = $pdo->prepare("
        UPDATE candidates SET
            score        = ?,
            trajectory   = ?,
            authenticity = ?,
            social_impact = ?,
            xai          = ?,
            tag          = ?,
            status       = 'pending'
        WHERE id = ?
    ");
    $stmt->execute([
        $score,
        $trajectory,
        $authenticity,
        $socialImpact,
        json_encode($xai_data),
        $tag,
        $candidateId,
    ]);

    error_log("[analyze_job] Кандидат #$candidateId обновлён. Score: $score, Tag: $tag");

} catch (Exception $e) {
    error_log("[analyze_job] Ошибка AI для кандидата #$candidateId: " . $e->getMessage());

    // Ставим статус error чтобы фронтенд не крутился вечно
    try {
        $stmt = $pdo->prepare("UPDATE candidates SET status = 'error', xai = ? WHERE id = ?");
        $stmt->execute([
            json_encode(['logs' => [], 'report' => 'Ошибка AI анализа: ' . $e->getMessage()]),
            $candidateId,
        ]);
    } catch (PDOException $dbErr) {
        error_log("[analyze_job] Не удалось записать ошибку в БД: " . $dbErr->getMessage());
    }
    exit(1);
}

exit(0);