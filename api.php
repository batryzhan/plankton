<?php
// api.php
require_once 'includes/db.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

/**
 * STEP 1: DATA NORMALIZATION
 * Candidates send multipart/form-data (via FormData in JS)
 * Admins send application/json
 */
if (!empty($_POST)) {
    // If the request is from the application form (FormData)
    $data = $_POST;
} else {
    // If the request is from the admin panel (JSON)
    $data = json_decode(file_get_contents('php://input'), true);
}

if (!$data) {
    echo json_encode(['ok' => false, 'error' => 'No data provided or invalid format']);
    exit();
}

$action = $data['action'] ?? '';

// --- ACTION: SUBMIT APPLICATION (Candidate) ---
if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['ok' => false, 'error' => 'Unauthorized: Please log in']);
        exit();
    }

    $name = $data['name'] ?? '';
    $city = $data['city'] ?? '';
    $essay = $data['essay'] ?? '';

    if (!$name || !$city || !$essay) {
        echo json_encode(['ok' => false, 'error' => 'Please fill all required fields']);
        exit();
    }

    // --- 1. HANDLE FILE UPLOADS (CV & VIDEO) ---
    $videoPath = '';
    $cvPath = '';

    // Handle Video
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $videoDir = 'uploads/videos/';
        if (!is_dir($videoDir)) mkdir($videoDir, 0777, true);
        
        $vExt = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
        $vName = 'video_' . uniqid() . '_' . time() . '.' . $vExt;
        $videoPath = $videoDir . $vName;
        
        if (!move_uploaded_file($_FILES['video']['tmp_name'], $videoPath)) {
            echo json_encode(['ok' => false, 'error' => 'Failed to save video file']);
            exit();
        }
    }

    // Handle CV (Optional but handled)
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $cvDir = 'uploads/cvs/';
        if (!is_dir($cvDir)) mkdir($cvDir, 0777, true);
        
        $cExt = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
        $cName = 'cv_' . uniqid() . '.' . $cExt;
        $cvPath = $cvDir . $cName;
        move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
    }

    // --- 2. INTEGRATE AI (GEMINI) ---
    require_once 'includes/gemini.php';
    $gemini = new GeminiService();

    try {
        // Send essay and details to Gemini for scoring
        $analysis = $gemini->analyzeCandidate($name, $city, $essay);

        // Map AI response
        $score = (float) $analysis['score'];
        $authenticity = (int) $analysis['authenticity'];
        $trajectory = $analysis['trajectory'];
        $social_impact = $analysis['social_impact'];
        $tag = $analysis['tag'];
        $xai_data = [
            'logs' => $analysis['xai'],
            'report' => $analysis['report']
        ];

        // --- 3. SAVE TO DATABASE ---
        // Ensure you have added the video_url column: 
        // ALTER TABLE candidates ADD COLUMN video_url VARCHAR(255) AFTER city;
        
        $stmt = $pdo->prepare("INSERT INTO candidates 
            (name, city, video_url, age, score, trajectory, authenticity, social_impact, essay, xai, tag, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        $stmt->execute([
            $name,
            $city,
            $videoPath,
            mt_rand(18, 25), // Random age since it's not in the form
            $score,
            $trajectory,
            $authenticity,
            $social_impact,
            $essay,
            json_encode($xai_data),
            $tag
        ]);

        // --- 4. RETURN RESPONSE TO FRONTEND ---
        echo json_encode([
            'ok' => true,
            'score' => $score,
            'status' => 'pending',
            'reasoning' => $analysis['report'],
            'xai' => $analysis['xai']
        ]);

    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'error' => "AI Core Error: " . $e->getMessage()]);
    }
    exit();
}

// --- ACTION: UPDATE STATUS (Admin Panel) ---
if ($action === 'update_status') {
    if (!isAdmin()) {
        echo json_encode(['ok' => false, 'error' => 'Access Denied: Admin only']);
        exit();
    }

    $id = (int) ($data['id'] ?? 0);
    $status = trim($data['status'] ?? '');

    if (!$id || !$status) {
        echo json_encode(['ok' => false, 'error' => 'Missing ID or Status']);
        exit();
    }

    $allowedStatuses = ['pending', 'shortlisted', 'rejected'];
    if (!in_array($status, $allowedStatuses)) {
        echo json_encode(['ok' => false, 'error' => "Invalid status: $status"]);
        exit();
    }

    try {
        $stmt = $pdo->prepare("UPDATE candidates SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['ok' => true]);
    } catch (PDOException $e) {
        echo json_encode(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit();
}

// Default response if no action matches
echo json_encode(['ok' => false, 'error' => 'Unknown system action: ' . $action]);