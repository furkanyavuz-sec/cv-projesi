<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "cv_db";

try {
    // Türkçe karakterlerin düzgün görünmesi için utf8mb4 kullanıyoruz.
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>