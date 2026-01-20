<?php

$host = 'localhost';
$db = 'warkop';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create sales table
    $sql = "CREATE TABLE IF NOT EXISTS `sales` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `order_id` bigint unsigned,
        `menu_id` bigint unsigned,
        `quantity` int NOT NULL DEFAULT 0,
        `total_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
        `date` date NOT NULL,
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY `order_id` (`order_id`),
        KEY `menu_id` (`menu_id`),
        KEY `date` (`date`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $pdo->exec($sql);
    echo "✓ Sales table created successfully!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
