<?php

$host = 'localhost';
$db = 'warkop';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check menus
    $stmt = $pdo->query("SELECT * FROM menus LIMIT 10");
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "===== MENU ITEMS =====\n";
    if (empty($menus)) {
        echo "❌ Tidak ada menu items. Membuat sample data...\n\n";
        
        // Insert sample menus
        $sampleMenus = [
            ['Kopi Hitam', 'Minuman', 'Kopi arabika pilihan disajikan panas', 15000],
            ['Kopi Susu', 'Minuman', 'Kopi dengan susu evaporasi yang creamy', 18000],
            ['Latte', 'Minuman', 'Espresso dengan susu steamed', 25000],
            ['Cappuccino', 'Minuman', 'Espresso dengan susu dan foam', 25000],
            ['Iced Coffee', 'Minuman', 'Kopi dingin dengan es batu', 18000],
            ['Teh Hangat', 'Minuman', 'Teh panas dengan gula dan susu', 12000],
            ['Teh Dingin', 'Minuman', 'Teh dingin yang segar', 12000],
            ['Chocolate Hot', 'Minuman', 'Chocolate panas yang nikmat', 20000],
            ['Croissant', 'Makanan', 'Pastry lezat yang renyah', 22000],
            ['Donat', 'Makanan', 'Donat empuk dengan berbagai rasa', 15000]
        ];

        $stmt = $pdo->prepare("INSERT INTO menus (name, category, description, price) VALUES (?, ?, ?, ?)");
        foreach ($sampleMenus as $menu) {
            $stmt->execute($menu);
        }

        echo "✓ Sample menus berhasil dibuat!\n\n";

        // Fetch and display
        $stmt = $pdo->query("SELECT id, name, price FROM menus");
        $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    foreach ($menus as $menu) {
        echo "ID: {$menu['id']} | Name: {$menu['name']} | Price: Rp " . number_format($menu['price'], 0) . "\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
