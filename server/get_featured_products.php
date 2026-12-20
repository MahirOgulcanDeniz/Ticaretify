<?php

require_once __DIR__ . '/connection.php';

$stmt = $conn->prepare("SELECT * FROM products LIMIT 4");
$stmt->execute();

$featured_products = $stmt->fetchAll();
