<?php

session_start();
require_once __DIR__ . '/connection.php';

// kullanıcı giriş yapmadıysa
if(!isset($_SESSION['logged_in'])){
    header('location: ../checkout.php?message=Lütfen siparis vermeden önce giris/kayit olunuz.');
    exit;
}

if(!isset($_POST['place_order']) || empty($_SESSION['cart'])){
    header('location: ../index.php');
    exit;
}

//1. user info al
$phone = $_POST['phone'] ?? '';
$city = $_POST['city'] ?? '';
$adress = $_POST['adress'] ?? '';
$user_id = $_SESSION['user_id'];
$order_date = date('Y-m-d H:i:s');

try {
    $conn->beginTransaction();

    //2. sepetteki ürünlerin güncel ad ve fiyatını db'den al
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $conn->prepare("SELECT product_id, product_name, product_image, product_price FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll();

    if(count($products) !== count($product_ids)){
        throw new RuntimeException('Sepette artık satılmayan bir ürün var');
    }

    $order_cost = 0;
    foreach($products as $product){
        $order_cost += $product['product_price'] * $_SESSION['cart'][$product['product_id']]['product_quantity'];
    }

    //3. yeni siparişi kaydet
    $stmt = $conn->prepare("INSERT INTO orders (order_cost,order_status,user_id,user_phone,user_city,user_address,order_date)
                VALUES (?,'ödenmedi',?,?,?,?,?)");
    $stmt->execute([$order_cost, $user_id, $phone, $city, $adress, $order_date]);
    $order_id = (int) $conn->lastInsertId();

    //4. tüm ürünleri kaydet
    $stmt = $conn->prepare("INSERT INTO order_items (order_id,product_id,product_name,product_image,product_price,product_quantity,user_id,order_date)
                VALUES (?,?,?,?,?,?,?,?)");
    foreach($products as $product){
        $stmt->execute([
            $order_id,
            $product['product_id'],
            $product['product_name'],
            $product['product_image'],
            $product['product_price'],
            $_SESSION['cart'][$product['product_id']]['product_quantity'],
            $user_id,
            $order_date,
        ]);
    }

    $conn->commit();
} catch (Throwable $ex) {
    if($conn->inTransaction()){
        $conn->rollBack();
    }
    error_log($ex->getMessage());
    header('location: ../account.php?error=Siparis olusturulamadi, lütfen tekrar deneyin');
    exit;
}

//5. ödeme sayfasına yönlendir
header('location: ../payment.php?order_id=' . $order_id);
exit;
