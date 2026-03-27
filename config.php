<?php
// config.php - Unified configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_course_hub');
define('DB_USER', 'root');
define('DB_PASS', 'root');

// Upload configuration - Use consistent paths
define('BASE_PATH', 'C:/xampp/htdocs/MyAssignment/');
define('UPLOAD_SERVER_PATH', BASE_PATH . 'uploads/');
define('UPLOAD_URL', 'http://localhost/MyAssignment/uploads/');

// Create uploads directory if it doesn't exist
if (!file_exists(UPLOAD_SERVER_PATH)) {
    mkdir(UPLOAD_SERVER_PATH, 0777, true);
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>