<?php
require_once 'includes/db.php';
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM candidates");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>