<?php
require_once 'includes/db.php';

try {
    echo "<h1>Deep Diagnostic: Candidates Table</h1>";

    // 1. Show Columns again to see IF the change actually took effect
    $stmt = $pdo->query("SHOW COLUMNS FROM candidates LIKE 'status'");
    $col = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<h3>Column Definition (status):</h3>";
    echo "<pre>" . print_r($col, true) . "</pre>";

    // 2. Show Create Table (Crucial for triggers/constraints)
    $stmt = $pdo->query("SHOW CREATE TABLE candidates");
    $create = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<h3>Full Schema:</h3>";
    echo "<pre>" . print_r($create['Create Table'], true) . "</pre>";

    // 3. Check for Triggers specifically
    $stmt = $pdo->query("SHOW TRIGGERS LIKE 'candidates'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h3>Triggers:</h3>";
    echo "<pre>" . print_r($triggers, true) . "</pre>";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>