<?php
require_once 'db_connect.php';

try {
    // Create logs table
    $sql1 = "CREATE TABLE IF NOT EXISTS logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        date_created DATE NOT NULL,
        office_campus VARCHAR(100) NOT NULL,
        forwarded_by VARCHAR(100) NOT NULL,
        doc_type VARCHAR(50) NOT NULL,
        title TEXT NOT NULL,
        amount DECIMAL(10,2) DEFAULT 0.00,
        received_by VARCHAR(100),
        forwarded_to VARCHAR(100),
        date_received DATE,
        status VARCHAR(20) DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql1);
    
    // Create routed_logs table
    $sql2 = "CREATE TABLE IF NOT EXISTS routed_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        doc_date DATE NOT NULL,
        doc_no VARCHAR(50) NOT NULL,
        sender VARCHAR(200) NOT NULL,
        subject TEXT NOT NULL,
        recipient VARCHAR(200) NOT NULL,
        status VARCHAR(20) DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql2);
    
    // Create users table
    $sql3 = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql3);
    
    // Insert default admin user if not exists
    $checkUser = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    if ($checkUser->fetchColumn() == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertUser = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $insertUser->execute(['admin', $hashedPassword]);
    }
    
    echo "All tables created successfully.";
    
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
?>