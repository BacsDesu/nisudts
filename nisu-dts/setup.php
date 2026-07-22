<?php
// setup.php - One-time setup script
require_once 'db_connect.php';

echo "<h2>Document Tracking System Setup</h2>";

try {
    // Check connection
    echo "✓ Connected to database successfully<br>";
    
    // Create tables
    $tables = [
        'logs' => "CREATE TABLE IF NOT EXISTS logs (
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
        )",
        
        'routed_logs' => "CREATE TABLE IF NOT EXISTS routed_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            doc_date DATE NOT NULL,
            doc_no VARCHAR(50) NOT NULL,
            sender VARCHAR(200) NOT NULL,
            subject TEXT NOT NULL,
            recipient VARCHAR(200) NOT NULL,
            status VARCHAR(20) DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        'users' => "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) DEFAULT 'admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];
    
    foreach ($tables as $table => $sql) {
        $pdo->exec($sql);
        echo "✓ Table '$table' created/verified<br>";
    }
    
    // Create default admin user
    $checkUser = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    if ($checkUser->fetchColumn() == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertUser = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $insertUser->execute(['admin', $hashedPassword]);
        echo "✓ Default admin user created (username: admin, password: admin123)<br>";
        echo "<strong>IMPORTANT: Change this password immediately after login!</strong><br>";
    } else {
        echo "✓ Admin user already exists<br>";
    }
    
    echo "<hr><h3 style='color:green;'>Setup completed successfully!</h3>";
    echo "<p>You can now:</p>";
    echo "<ol>
        <li><a href='login.php'>Login to the system</a></li>
        <li>Delete this setup.php file for security</li>
        <li>Start adding documents to your tracking system</li>
    </ol>";
    
} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error during setup:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<p>Check your database credentials in db_connect.php</p>";
}
?>