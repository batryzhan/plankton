<?php
$host = 'localhost';
$dbname = 'plankton';
$username = 'root';
$password = ''; // В OpenServer/XAMPP по умолчанию пусто или 'root'

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>