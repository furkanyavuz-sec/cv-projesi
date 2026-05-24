<?php
// send_message.php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form verilerini alıyoruz
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => '> Hata: Eksik veri algılandı!']);
        exit;
    }

    try {
        // SQL Injection engellemek için Prepared Statement kullanıyoruz
        $stmt = $db->prepare("INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':message' => $message
        ]);

        echo json_encode(['status' => 'success', 'message' => '> Mesaj güvenli kanal üzerinden iletildi. [HTTP 200 OK]']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => '> Bağlantı hatası: Mesaj veri tabanına yazılamadı!']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => '> Geçersiz istek yöntemi!']);
}
?>