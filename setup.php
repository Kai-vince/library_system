<?php
// setup.php - run once to create database tables and default admin user
require 'config_dbonly.php';

$DB_NAME = 'library_db';
$mysqli->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci") or die($mysqli->error);
$mysqli->select_db($DB_NAME) or die($mysqli->error);

// Create tables
$queries = [];

// admins
$queries[] = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// books
$queries[] = "CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255),
    pages INT DEFAULT 0,
    language VARCHAR(50),
    status ENUM('available','borrowed') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// members
$queries[] = "CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(255) NOT NULL,
    phoneNumber VARCHAR(50),
    emailAddress VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// borrowed_books
$queries[] = "CREATE TABLE IF NOT EXISTS borrowed_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE,
    return_date DATE NULL,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
) ENGINE=InnoDB;";

foreach($queries as $q){
    if(!$mysqli->query($q)){
        echo "Error creating table: " . $mysqli->error;
    }
}

// Insert default admin
$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows == 0){
    $ins = $mysqli->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $ins->bind_param('ss', $username, $password);
    $ins->execute();
    echo "Default admin created: username='admin' password='admin123'<br>";
} else {
    echo "Admin already exists.<br>";
}

echo "Setup finished. Please delete setup.php after use for security.<br>";
?>
