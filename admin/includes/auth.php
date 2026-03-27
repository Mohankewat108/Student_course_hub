<?php
require_once 'config.php';

// Only allow access to logged in users
requireLogin();

// Get current admin info
$stmt = $pdo->prepare("SELECT * FROM Admins WHERE AdminID = ?");
$stmt->execute([$_SESSION['admin_id']]);
$current_admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>