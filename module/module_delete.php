<?php
require_once "module_dbconnection.php";

// Accept both GET (from a link) and POST (from a form)
$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM moduledetails WHERE ModuleDetailID = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Delete failed: " . $e->getMessage());
    }
}

header("Location: module_show.php");
exit;