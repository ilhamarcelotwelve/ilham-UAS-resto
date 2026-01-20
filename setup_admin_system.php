<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=warkop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create admin table
    $sql1 = "CREATE TABLE IF NOT EXISTS admins (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username varchar(255) NOT NULL UNIQUE,
        email varchar(255) NOT NULL UNIQUE,
        password varchar(255) NOT NULL,
        name varchar(255) NOT NULL,
        remember_token varchar(100),
        created_at timestamp NULL,
        updated_at timestamp NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create menu table
    $sql2 = "CREATE TABLE IF NOT EXISTS menus (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name varchar(255) NOT NULL,
        category varchar(100) NOT NULL,
        description text,
        price decimal(10, 2) NOT NULL,
        stok int NOT NULL DEFAULT 100,
        image varchar(255),
        is_active tinyint(1) DEFAULT 1,
        created_at timestamp NULL,
        updated_at timestamp NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create orders table
    $sql3 = "CREATE TABLE IF NOT EXISTS orders (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        order_number varchar(50) NOT NULL UNIQUE,
        menu_id bigint unsigned NOT NULL,
        quantity int NOT NULL,
        price decimal(10, 2) NOT NULL,
        subtotal decimal(10, 2) NOT NULL,
        status varchar(50) DEFAULT 'pending',
        created_at timestamp NULL,
        updated_at timestamp NULL,
        FOREIGN KEY (menu_id) REFERENCES menus(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create sales table
    $sql4 = "CREATE TABLE IF NOT EXISTS sales (
        id bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
        order_id bigint unsigned NOT NULL,
        total_amount decimal(10, 2) NOT NULL,
        payment_method varchar(100),
        notes text,
        created_at timestamp NULL,
        updated_at timestamp NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql1);
    echo "✓ Tabel admins berhasil dibuat\n";
    
    $pdo->exec($sql2);
    echo "✓ Tabel menus berhasil dibuat\n";
    
    $pdo->exec($sql3);
    echo "✓ Tabel orders berhasil dibuat\n";
    
    $pdo->exec($sql4);
    echo "✓ Tabel sales berhasil dibuat\n";
    
    // Insert admin user
    $username = 'superadmin';
    $password = password_hash('warkop2026', PASSWORD_BCRYPT);
    $email = 'admin@warkop.com';
    $name = 'Super Admin';
    
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, name, created_at, updated_at) 
                          VALUES (?, ?, ?, ?, NOW(), NOW())");
    $stmt->execute([$username, $email, $password, $name]);
    
    echo "✓ Admin user (superadmin) berhasil dibuat\n";
    
    // Insert sample menu items
    $menus = [
        ['Espresso', 'Kopi', 'Kopi murni tanpa campuran, kaya rasa dan aroma', 18000, 50],
        ['Americano', 'Kopi', 'Espresso dengan tambahan air panas', 16000, 50],
        ['Cappuccino', 'Kopi', 'Kopi dengan susu lembut dan crema', 22000, 40],
        ['Latte', 'Kopi', 'Kopi dengan dominasi susu, rasa lembut', 20000, 45],
        ['Macchiato', 'Kopi', 'Espresso dengan tanda susu', 19000, 40],
        ['Mocha', 'Kopi', 'Perpaduan kopi dan coklat', 24000, 35],
        ['Iced Espresso', 'Minuman Dingin', 'Espresso dingin yang menyegarkan', 18000, 60],
        ['Iced Latte', 'Minuman Dingin', 'Kopi segar dengan es dan susu', 20000, 60],
        ['Iced Cappuccino', 'Minuman Dingin', 'Cappuccino dingin yang sempurna', 22000, 50],
        ['Iced Mocha', 'Minuman Dingin', 'Mocha dingin dengan es batu', 24000, 40],
        ['Cold Brew', 'Minuman Dingin', 'Kopi dingin hasil perendaman lama', 21000, 50],
        ['Es Kopi Susu', 'Minuman Dingin', 'Minuman tradisional yang nikmat', 19000, 60],
        ['Croissant', 'Makanan', 'Pastry lezat yang cocok menemani kopi', 25000, 30],
        ['Cookie', 'Makanan', 'Kue kering yang renyah dan lezat', 15000, 50],
        ['Cupcake', 'Makanan', 'Kue cup dengan berbagai rasa pilihan', 28000, 40],
        ['Sandwich', 'Makanan', 'Sandwich lezat dengan isian pilihan', 35000, 25],
        ['Cheese Cake', 'Makanan', 'Kue keju premium yang lumer di lidah', 40000, 20],
        ['Salad Segar', 'Makanan', 'Salad sayuran segar dengan dressing', 32000, 35],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO menus (name, category, description, price, stok, created_at, updated_at) 
                          VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    
    foreach ($menus as $menu) {
        $stmt->execute($menu);
    }
    
    echo "✓ " . count($menus) . " menu items berhasil ditambahkan\n";
    
    // Insert sample sales data
    $sales_data = [
        [1, 2, 18000 * 2],
        [2, 1, 22000],
        [3, 3, 20000 * 3],
        [4, 1, 25000],
        [5, 2, 28000 * 2],
        [6, 1, 35000],
        [1, 4, 18000 * 4],
        [2, 2, 21000 * 2],
    ];
    
    foreach ($sales_data as $data) {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, menu_id, quantity, price, subtotal, status, created_at, updated_at) 
                              VALUES (?, ?, ?, ?, ?, 'completed', NOW(), NOW())");
        $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $stmt->execute([$order_number, $data[0], $data[1], $data[2] / $data[1], $data[2]]);
        
        $order_id = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO sales (order_id, total_amount, payment_method, created_at, updated_at) 
                              VALUES (?, ?, 'cash', NOW(), NOW())");
        $stmt->execute([$order_id, $data[2]]);
    }
    
    echo "✓ Sample sales data berhasil ditambahkan\n";
    
    echo "\n✅ Semua setup database berhasil!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
