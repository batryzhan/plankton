<?php
/**
 * Plankton Core API
 * Updated for Decentrathon 5.0
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/gemini.php';

header('Content-Type: application/json');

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

if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
        exit();
    }

    $name = trim($data['name'] ?? '');
    $city = trim($data['city'] ?? '');
    $essay = trim($data['essay'] ?? '');

    if (!$name || !$city || !$essay) {
        echo json_encode(['ok' => false, 'error' => 'Fill Name, City and Essay']);
        exit();
    }

    $gemini = new GeminiService();

    try {
        $ai = $gemini->analyzeCandidate($name, $city, $essay);

        // --- AUTOMATIC STATUS LOGIC ---
        $finalScore = (float) ($ai['score'] ?? 0.0);
        $reportText = $ai['report'] ?? 'Analysis complete.';
        $finalStatus = 'pending';

        // 1. Check for Fraud
        if (isset($ai['consistency_pass']) && $ai['consistency_pass'] === false) {
            $finalStatus = 'rejected';
            $finalScore = 0.0;
            $reportText = "SYSTEM ALERT: Identity Mismatch. " . ($ai['rejection_reason'] ?? '');
        }
        // 2. Automatic Acceptance based on score
        else if ($finalScore >= 7.0) {
            $finalStatus = 'shortlisted';
        }
        // 3. Automatic Rejection for low scores
        else if ($finalScore < 4.0) {
            $finalStatus = 'rejected';
        }

        // Truncate strings for DB safety
        $cleanTrajectory = mb_substr($ai['trajectory'] ?? 'N/A', 0, 50);
        $cleanTag = mb_substr($ai['tag'] ?? 'Candidate', 0, 50);
        $cleanImpact = mb_substr($ai['social_impact'] ?? '', 0, 255);

        $xai_data = [
            'logs' => $ai['xai'] ?? [],
            'report' => $reportText
        ];

        // --- SAVE TO DATABASE ---
        $stmt = $pdo->prepare("INSERT INTO candidates 
            (name, city, video_url, score, trajectory, authenticity, social_impact, essay, xai, tag, status) 
            VALUES (?, ?, '', ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $name,
            $city,
            $finalScore,
            $cleanTrajectory,
            (int) ($ai['authenticity'] ?? 0),
            $cleanImpact,
            $essay,
            json_encode($xai_data),
            $cleanTag,
            $finalStatus
        ]);

        $candidateId = $pdo->lastInsertId();

        echo json_encode([
            'ok' => true,
            'id' => $candidateId,
            'status' => $finalStatus,
            'score' => $finalScore,
            'reasoning' => $reportText,
            'xai' => $ai['xai'] ?? []
        ]);

    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'error' => "AI Engine Error: " . $e->getMessage()]);
    }
    exit();
}

if ($action === 'update_status') {
    if (!isAdmin()) {
        echo json_encode(['ok' => false, 'error' => 'Forbidden']);
        exit();
    }
    $id = (int) ($data['id'] ?? 0);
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