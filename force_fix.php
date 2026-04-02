<?php
require_once 'includes/db.php';

try {
    echo "Attempting to fix 'candidates' table status column...<br>";

    // Check current definition
    $stmt = $pdo->query("SHOW COLUMNS FROM candidates LIKE 'status'");
    $col = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($col) {
        echo "Current 'status' definition: " . $col['Type'] . "<br>";

        // Force update to VARCHAR to avoid ENUM issues
        $pdo->exec("ALTER TABLE candidates MODIFY COLUMN status VARCHAR(50) DEFAULT 'pending'");
        echo "✓ Status column modified to VARCHAR(50)<br>";
    } else {
        echo "Status column not found, adding it...<br>";
        $pdo->exec("ALTER TABLE candidates ADD COLUMN status VARCHAR(50) DEFAULT 'pending'");
        echo "✓ Status column added.<br>";
    }

    echo "✓ Success! Try refreshing the admin panel.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>