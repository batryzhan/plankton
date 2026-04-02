<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

try {
    echo "<h1>Plankton Database Repair</h1>";

    // 1. Create/Update Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('USER', 'ADMIN') DEFAULT 'USER',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "✓ Users table ready.<br>";

    // Check if 'role' column exists, if not add it
    $result = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    if (!$result->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('USER', 'ADMIN') DEFAULT 'USER' AFTER password_hash");
        echo "✓ Added 'role' column to users table.<br>";
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS candidates (id INT AUTO_INCREMENT PRIMARY KEY) ENGINE=InnoDB");
    echo "✓ Candidates table confirmed.<br>";

    // Columns to ensure exist
    $columns = [
        "user_id" => "INT NULL",
        "name" => "VARCHAR(255) NOT NULL",
        "email" => "VARCHAR(255)",
        "age" => "INT",
        "city" => "VARCHAR(100)",
        "essay" => "TEXT",
        "trajectory" => "VARCHAR(255)",
        "authenticity" => "VARCHAR(50)",
        "social_impact" => "VARCHAR(255)",
        "score" => "DECIMAL(3, 1)",
        "tag" => "VARCHAR(100)",
        "xai" => "JSON",
        "status" => "VARCHAR(50) DEFAULT 'pending'",
        "created_at" => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP"
    ];

    foreach ($columns as $col => $definition) {
        $check = $pdo->query("SHOW COLUMNS FROM candidates LIKE '$col'");
        if (!$check->fetch()) {
            $pdo->exec("ALTER TABLE candidates ADD COLUMN $col $definition");
            echo "✓ Added missing column '$col' to candidates table.<br>";
        } else {
            // Force update existing column definition
            $pdo->exec("ALTER TABLE candidates MODIFY COLUMN $col $definition");
            echo "✓ Verified/Updated column '$col' definition.<br>";
        }
    }
    echo "✓ All candidate columns verified.<br>";

    // 3. Ensure Admin User exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = 'admin@plankton.com'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $hash = password_hash('password', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'ADMIN')")
            ->execute(['Aizat Seitkali', 'admin@plankton.com', $hash]);
        echo "✓ Created admin user (admin@plankton.com / password).<br>";
    } else {
        // Ensure role is ADMIN for this email
        $pdo->exec("UPDATE users SET role = 'ADMIN' WHERE email = 'admin@plankton.com'");
        echo "✓ Admin user confirmed.<br>";
    }

    // 4. Seed if empty
    $count = $pdo->query("SELECT COUNT(*) FROM candidates")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("INSERT INTO candidates (name, city, age, score, trajectory, authenticity, social_impact, tag, essay, xai, status) VALUES
            ('Данияр Оспанов', 'Алматы', 21, 9.2, 'Exponential', '98%', 'High', 'High Potential', 'Мое эссе о будущем технологий в Казахстане...', '[\"Growth score: 0.92\", \"Social impact: High\", \"Authenticity: 98%\"]', 'pending'),
            ('Алия Султанова', 'Астана', 22, 4.5, 'Stagnant', '12%', 'Low', 'GPT_RISK', 'Я хочу учиться в inVision U потому что это круто...', '[\"GPT pattern detected (0.88)\", \"Social impact: Low\"]', 'pending')");
        echo "✓ Sample candidates seeded.<br>";
    }

    echo "<br><strong style='color: green;'>DATABASE IS READY!</strong><br>";
    echo "<a href='admin_panel.php'>Go to Admin Panel</a>";

} catch (Exception $e) {
    echo "<br><strong style='color: red;'>ERROR: </strong>" . $e->getMessage();
}
?>