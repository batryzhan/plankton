<?php
require_once 'includes/db.php';
try {
    $pdo->exec("ALTER TABLE candidates ADD COLUMN IF NOT EXISTS reasoning TEXT AFTER xai");
    echo "✓ Added 'reasoning' column to candidates table.";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>