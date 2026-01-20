<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=warkop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create migrations table
    $sql1 = "CREATE TABLE IF NOT EXISTS migrations (
        id int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        migration varchar(255) NOT NULL,
        batch int NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create users table
    $sql2 = "CREATE TABLE IF NOT EXISTS users (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name varchar(255) NOT NULL,
        email varchar(255) NOT NULL UNIQUE,
        email_verified_at timestamp NULL,
        password varchar(255) NOT NULL,
        remember_token varchar(100),
        created_at timestamp NULL,
        updated_at timestamp NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create cache table
    $sql3 = "CREATE TABLE IF NOT EXISTS cache (
        key varchar(255) NOT NULL PRIMARY KEY,
        value longtext NOT NULL,
        expiration int NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create sessions table
    $sql4 = "CREATE TABLE IF NOT EXISTS sessions (
        id varchar(255) NOT NULL PRIMARY KEY,
        user_id bigint unsigned,
        ip_address varchar(45),
        user_agent text,
        payload longtext NOT NULL,
        last_activity int NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create jobs table
    $sql5 = "CREATE TABLE IF NOT EXISTS jobs (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        queue varchar(255) NOT NULL,
        payload longtext NOT NULL,
        attempts tinyint unsigned NOT NULL DEFAULT 0,
        reserved_at int unsigned,
        available_at int unsigned NOT NULL,
        created_at int unsigned NOT NULL,
        KEY queue (queue)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql1);
    echo "✓ Tabel migrations berhasil dibuat\n";
    
    $pdo->exec($sql2);
    echo "✓ Tabel users berhasil dibuat\n";
    
    $pdo->exec($sql3);
    echo "✓ Tabel cache berhasil dibuat\n";
    
    $pdo->exec($sql4);
    echo "✓ Tabel sessions berhasil dibuat\n";
    
    $pdo->exec($sql5);
    echo "✓ Tabel jobs berhasil dibuat\n";
    
    echo "\n✓ Semua tabel berhasil dibuat!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
