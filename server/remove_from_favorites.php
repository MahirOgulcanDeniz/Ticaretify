<?php
session_start();
require_once __DIR__ . '/connection.php';

// Kullanıcı oturum açmamışsa giriş sayfasına yönlendir
if (!isset($_SESSION['logged_in'])) {
    header('location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: ../favorites.php');
    exit();
}

try {
    // Favorilerden çıkar
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], (int) ($_POST['product_id'] ?? 0)]);
    header('location: ../favorites.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    echo "Favorilerden çıkarma işlemi başarısız oldu.";
}
