<?php

require_once __DIR__ . '/connection.php';

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='watches' LIMIT 4");
$stmt->execute();

$watches_products = $stmt->fetchAll();
