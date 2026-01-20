<?php

$host = 'localhost';
$db = 'warkop';
$user = 'root';
$pass = '';
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if admin exists
    $stmt = $pdo->query("SELECT * FROM admins");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "===== ADMIN USERS =====\n";
    if (empty($admins)) {
        echo "❌ Tidak ada admin. Membuat user...\n\n";
        
        // Create admin
        $username = 'superadmin';
        $password = 'warkop2026';
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hashedPassword]);
        
        echo "✓ Admin user created!\n";
        echo "Username: $username\n";
        echo "Password: $password\n\n";
    } else {
        foreach ($admins as $admin) {
            echo "ID: {$admin['id']}, Username: {$admin['username']}\n";
        }
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
