<?php
// Database setup script
require_once 'config.php';

function createDatabase() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully<br>";
    } else {
        echo "Error creating database: " . $conn->error . "<br>";
    }
    
    $conn->select_db(DB_NAME);
    
    // SQL for creating tables
    $tables = [
        "contacts" => "CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            message TEXT NOT NULL,
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_submitted (submitted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "services" => "CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            service_name VARCHAR(150) NOT NULL,
            description TEXT,
            image_path VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_service_name (service_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "photographer_profile" => "CREATE TABLE IF NOT EXISTS photographer_profile (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            bio TEXT,
            experience_years INT,
            profile_image VARCHAR(255),
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    // Create tables
    foreach ($tables as $tableName => $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "Table '$tableName' created successfully<br>";
        } else {
            echo "Error creating table '$tableName': " . $conn->error . "<br>";
        }
    }
    
    // Insert sample data
    insertSampleData($conn);
    
    $conn->close();
}

function insertSampleData($conn) {
    // Sample services
    $services = [
        ['Wedding Photography', 'Capture your special day with elegance and emotion.', 'service-wedding.jpg'],
        ['Graduation Photography', 'Celebrate academic achievement with professional portraits.', 'service-graduation.jpg'],
        ['Event Photography', 'Professional coverage for corporate events and special occasions.', 'service-event.jpg'],
        ['Portrait / Outdoor Shoots', 'Stunning portraits in natural settings.', 'service-portrait.jpg']
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO services (service_name, description, image_path) VALUES (?, ?, ?)");
    
    foreach ($services as $service) {
        $stmt->bind_param("sss", $service[0], $service[1], $service[2]);
        $stmt->execute();
    }
    
    // Sample photographer profile
    $photographer = [
        'Sarah Johnson',
        'With over a decade of professional photography experience, Sarah specializes in capturing genuine emotions and creating timeless memories. Her artistic approach combines technical precision with creative storytelling.',
        10,
        'photographer.jpg'
    ];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO photographer_profile (name, bio, experience_years, profile_image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $photographer[0], $photographer[1], $photographer[2], $photographer[3]);
    $stmt->execute();
    
    echo "Sample data inserted successfully<br>";
    
    $stmt->close();
}

// Run database setup
createDatabase();
?>