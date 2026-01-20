<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=warkop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Disable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    
    // Drop old tables
    $pdo->exec("DROP TABLE IF EXISTS sales");
    $pdo->exec("DROP TABLE IF EXISTS orders");
    
    // Re-enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    
    // Create new orders table with proper structure
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        order_number varchar(50) NOT NULL UNIQUE,
        customer_name varchar(255) NOT NULL,
        customer_phone varchar(20),
        items longtext NOT NULL,
        total_price decimal(12, 2) NOT NULL,
        notes text,
        status varchar(50) DEFAULT 'pending',
        payment_method varchar(100),
        created_at timestamp NULL,
        updated_at timestamp NULL,
        KEY status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "✓ Tabel orders berhasil dibuat/diupdate\n";
    
    // Add some sample order data for demo
    $orders = [
        ['ORD-20260105-001', 'Budi Santoso', '081234567890', json_encode([['id' => 1, 'name' => 'Espresso', 'qty' => 2, 'price' => 18000]]), 36000, 'Tidak perlu gula', 'completed', 'cash'],
        ['ORD-20260105-002', 'Siti Nurhasanah', '082345678901', json_encode([['id' => 2, 'name' => 'Cappuccino', 'qty' => 1, 'price' => 22000], ['id' => 13, 'name' => 'Croissant', 'qty' => 1, 'price' => 25000]]), 47000, 'Panas', 'completed', 'cash'],
        ['ORD-20260105-003', 'Ahmad Rifai', '083456789012', json_encode([['id' => 3, 'name' => 'Latte', 'qty' => 3, 'price' => 20000]]), 60000, '', 'pending', 'manual'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_phone, items, total_price, notes, status, payment_method, created_at, updated_at) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    
    foreach ($orders as $order) {
        $stmt->execute($order);
    }
    
    echo "✓ Sample order data berhasil ditambahkan\n";
    echo "\n✅ Database orders setup selesai!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
