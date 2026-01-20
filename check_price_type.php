<?php

$host = 'localhost';
$db = 'warkop';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check price column data type
    $stmt = $pdo->query("SHOW COLUMNS FROM menus WHERE Field = 'price'");
    $column = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "Price Column Info:\n";
    echo "Field: " . $column['Field'] . "\n";
    echo "Type: " . $column['Type'] . "\n";
    echo "Null: " . $column['Null'] . "\n";
    echo "Default: " . $column['Default'] . "\n\n";

    // Get first 3 menus with raw price values
    $stmt = $pdo->query("SELECT id, name, price, CAST(price AS UNSIGNED) as int_price FROM menus LIMIT 3");
    echo "Sample menu prices:\n";
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $menu) {
        echo "ID {$menu['id']}: {$menu['name']} - Price: {$menu['price']} (type: " . gettype($menu['price']) . "), IntPrice: {$menu['int_price']}\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
