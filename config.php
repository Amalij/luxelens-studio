<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'photography_website_db');

// Website Configuration
define('SITE_NAME', 'LuxeLens Studio');
define('SITE_EMAIL', 'hello@luxelensstudio.com');
define('ADMIN_EMAIL', 'admin@luxelensstudio.com');

// Timezone
date_default_timezone_set('America/New_York');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Send email notification
function sendEmailNotification($name, $email, $message) {
    $to = ADMIN_EMAIL;
    $subject = "New Contact Form Submission - " . SITE_NAME;
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $body = "
    <html>
    <body>
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Message:</strong></p>
        <p>" . nl2br($message) . "</p>
        <hr>
        <p>This message was sent from the contact form on " . SITE_NAME . " website.</p>
    </body>
    </html>
    ";
    
    return mail($to, $subject, $body, $headers);
}
?>