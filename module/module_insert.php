<?php
require_once "module_dbconnection.php";

$ModuleName     = trim($_POST['ModuleName']);
$ModuleLeaderID = (int) $_POST['ModuleLeaderID'];
$Description    = trim($_POST['Description']);

// ✅ Save to central uploads folder
$imageName = null;
if (!empty($_FILES['Image']['name'])) {
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $imageName = time() . "_" . basename($_FILES['Image']['name']);
    move_uploaded_file($_FILES['Image']['tmp_name'], $uploadDir . $imageName);
}

$sql  = "INSERT INTO modules (ModuleName, ModuleLeaderID, Description, Image)
         VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ModuleName, $ModuleLeaderID, $Description, $imageName]);

header("Location: module_show.php");
exit;
?>