<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=warkop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "CREATE TABLE IF NOT EXISTS migrations (
        id int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        migration varchar(255) NOT NULL,
        batch int NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "Tabel migrations berhasil dibuat!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
