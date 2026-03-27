<?php
$host = "localhost";
$database = "student_course_hub";
$username = "root";
$password = "root";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
}

catch (PDOException $e) {
    echo "Connection Failed".$e->getMessage();
}
?>