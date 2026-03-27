<?php
// module_dbconnection.php

$host = 'localhost';
$db   = 'student_course_hub';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// ── Upload path constant ──
define('UPLOAD_SERVER_PATH', 'C:/xampp/htdocs/MyAssignment/uploads/');
define('UPLOAD_URL_PATH', '/MyAssignment/uploads/');