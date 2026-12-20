<?php

require_once __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $feedback = $_POST['feedback'] ?? '';

    try {
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, feedback) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $feedback]);
        echo "Geri bildiriminiz için teşekkür ederiz!";
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        echo "Bir hata oluştu. Lütfen tekrar deneyiniz.";
    }
} else {
    header('Location: ../contact.php');
}
