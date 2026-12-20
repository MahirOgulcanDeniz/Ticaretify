<?php

require_once __DIR__ . '/helpers.php';

try {
    $conn = new PDO('mysql:host=localhost;dbname=php_project;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Sorgu ile veri sunucuya ayrı gönderilsin (gerçek prepared statement)
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    die("Couldn't connect the database");
}
