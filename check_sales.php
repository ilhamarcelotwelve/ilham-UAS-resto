<?php

$host = 'localhost';
$db = 'warkop';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check sales table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM sales");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Sales table records: " . $result['count'] . "\n";
    
    if ($result['count'] == 0) {
        echo "\n⚠️ Sales table is empty. Creating sample data...\n\n";
        
        // Get menus for sample data
        $menus = $pdo->query("SELECT id FROM menus LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        
        // Insert sample sales
        $stmt = $pdo->prepare("INSERT INTO sales (menu_id, quantity, total_amount, date, created_at, updated_at) 
                              VALUES (?, ?, ?, ?, NOW(), NOW())");
        
        for ($i = 0; $i < 20; $i++) {
            $menuId = $menus[array_rand($menus)]['id'];
            $quantity = rand(1, 5);
            $amount = $quantity * rand(15000, 40000);
            $date = date('Y-m-d', strtotime("-" . rand(0, 6) . " days"));
            
            $stmt->execute([$menuId, $quantity, $amount, $date]);
        }
        
        echo "✓ Created 20 sample sales records!\n";
    } else {
        echo "✓ Sales table already has data\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
