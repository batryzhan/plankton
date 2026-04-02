<?php
// api.php
require_once 'includes/db.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['ok' => false, 'error' => 'No data provided']);
    exit();
}

$action = $data['action'] ?? 'update_status';

// --- ACTION: SUBMIT APPLICATION (Candidate) ---
if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
        exit();
    }

    $name = $data['name'] ?? '';
    $city = $data['city'] ?? '';
    $essay = $data['essay'] ?? '';

    if (!$name || !$city || !$essay) {
        echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
        exit();
    }

    // --- REAL AI INTEGRATION ---
    require_once 'includes/gemini.php';
    $gemini = new GeminiService();

    try {
        // Call Gemini for real analysis
        $analysis = $gemini->analyzeCandidate($name, $city, $essay);

        $score = (float) $analysis['score'];
        $authenticity = (int) $analysis['authenticity'];
        $trajectory = $analysis['trajectory'];
        $social_impact = $analysis['social_impact'];
        $tag = $analysis['tag'];

        // Unified AI Data structure
        $xai_data = [
            'logs' => $analysis['xai'],
            'report' => $analysis['report']
        ];

        $age = mt_rand(19, 25);

        $stmt = $pdo->prepare("INSERT INTO candidates (name, city, age, score, trajectory, authenticity, social_impact, essay, xai, tag, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([
            $name,
            $city,
            $age,
            $score,
            $trajectory,
            $authenticity,
            $social_impact,
            $essay,
            json_encode($xai_data),
            $tag
        ]);

        echo json_encode([
            'ok' => true,
            'score' => $score,
            'reasoning' => $analysis['report'],
            'xai' => $analysis['xai']
        ]);
    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'error' => "AI Error: " . $e->getMessage()]);
    }
    exit();
}

// --- ACTION: UPDATE STATUS (Admin only) ---
if ($action === 'update_status' || !isset($data['action'])) {
    if (!isAdmin()) {
        echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
        exit();
    }

    if (isset($data['id']) && isset($data['status'])) {
        $id = (int) $data['id'];
        $status = trim($data['status']);

        if (!in_array($status, ['pending', 'shortlisted', 'rejected'])) {
            echo json_encode(['ok' => false, 'error' => "Invalid status: '$status'"]);
            exit();
        }

        try {
            $stmt = $pdo->prepare("UPDATE candidates SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(['ok' => true]);
        } catch (PDOException $e) {
            $error = $e->getMessage();
            echo json_encode(['ok' => false, 'error' => "SQL Error: $error | Status: '$status' | ID: $id"]);
        }
    } else {
        echo json_encode(['ok' => false, 'error' => 'Missing parameters']);
    }
    exit();
}

echo json_encode(['ok' => false, 'error' => 'Unknown action']);
?>