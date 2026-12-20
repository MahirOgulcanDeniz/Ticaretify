<?php
session_start();
require_once __DIR__ . '/connection.php';

// Eğer kullanıcı oturum açmamışsa, login.php'ye yönlendir
if (!isset($_SESSION['logged_in'])) {
    header('location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int) ($_POST['product_id'] ?? 0);

try {
    // Kullanıcının bu ürünü zaten favorilere eklemiş olup olmadığını kontrol et
    $stmt = $conn->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);

    if ($stmt->fetchColumn() == 0) {
        $stmt = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
    }

    header('location: ../favorites.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    header('location: ../single_product.php?product_id=' . $product_id . '&error=Ürün favorilere eklenirken bir hata oluştu');
}
