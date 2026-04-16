<?php
$host = 'localhost';
$dbname = 'courseproj';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
function getAllExhibitions($pdo) {
    $stmt = $pdo->query("SELECT * FROM exhibitions ORDER BY exhib_id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getSliderExhibitions($pdo) {
    $stmt = $pdo->query("SELECT * FROM exhibitions LIMIT 6");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getPopularExhibitions($pdo) {
    $stmt = $pdo->query("SELECT * FROM exhibitions LIMIT 8 OFFSET 6");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>