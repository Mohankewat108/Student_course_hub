<?php
require_once "module_dbconnection.php";

$ModuleID       = (int) $_POST['ModuleID'];
$ModuleName     = trim($_POST['ModuleName']);
$ModuleLeaderID = (int) $_POST['ModuleLeaderID'];
$Description    = trim($_POST['Description']);

// Keep existing image unless new one uploaded
$stmt = $pdo->prepare("SELECT Image FROM modules WHERE ModuleID = ?");
$stmt->execute([$ModuleID]);
$current   = $stmt->fetch();
$imageName = $current['Image'];

// ✅ Save to central uploads folder
// ✅ Only add time() prefix to the ORIGINAL filename, never to an existing DB filename
if (!empty($_FILES['Image']['name'])) {
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    // Use only the original uploaded filename, not the existing DB value
    $imageName = time() . "_" . basename($_FILES['Image']['name']);
    move_uploaded_file($_FILES['Image']['tmp_name'], $uploadDir . $imageName);
} else {
    $imageName = $current['Image']; // keep existing — do NOT add prefix again
}

$sql  = "UPDATE modules
         SET ModuleName=?, ModuleLeaderID=?, Description=?, Image=?
         WHERE ModuleID=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ModuleName, $ModuleLeaderID, $Description, $imageName, $ModuleID]);

header("Location: module_show.php");
exit;
?>