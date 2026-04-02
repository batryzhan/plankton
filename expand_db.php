<?php
require_once 'includes/db.php';

try {
    echo "Attempting to expand column sizes for AI data...<br>";

    // Expand trajectory
    $pdo->exec("ALTER TABLE candidates MODIFY COLUMN trajectory VARCHAR(255) DEFAULT NULL");
    echo "✓ Expanded 'trajectory' to VARCHAR(255)<br>";

    // Expand social_impact
    $pdo->exec("ALTER TABLE candidates MODIFY COLUMN social_impact VARCHAR(255) DEFAULT NULL");
    echo "✓ Expanded 'social_impact' to VARCHAR(255)<br>";

    // Expand tag
    $pdo->exec("ALTER TABLE candidates MODIFY COLUMN tag VARCHAR(100) DEFAULT NULL");
    echo "✓ Expanded 'tag' to VARCHAR(100)<br>";

    echo "<h3>Success! Expansion complete.</h3>";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>