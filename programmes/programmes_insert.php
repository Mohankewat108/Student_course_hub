<?php
require_once "programmes_dbconnection.php";

define('UPLOAD_SERVER_PATH', 'C:/xampp/htdocs/MyAssignment/uploads/');

$ProgrammeName = trim($_POST['ProgrammeName']);
$LevelID = (int) $_POST['LevelID'];
$ProgrammeLeaderID = (int) $_POST['ProgrammeLeaderID'];
$Description = trim($_POST['Description']);

// Handle image upload
$imageName = null;
if (!empty($_FILES['Image']['name']) && $_FILES['Image']['error'] === UPLOAD_ERR_OK) {
    // Create folder if not exists
    if (!is_dir(UPLOAD_SERVER_PATH)) {
        mkdir(UPLOAD_SERVER_PATH, 0755, true);
    }
    
    $extension = pathinfo($_FILES['Image']['name'], PATHINFO_EXTENSION);
    $imageName = time() . "_" . uniqid() . "." . $extension;
    $uploadPath = UPLOAD_SERVER_PATH . $imageName;
    
    if (!move_uploaded_file($_FILES['Image']['tmp_name'], $uploadPath)) {
        die("Failed to upload image");
    }
}

$sql = "INSERT INTO programmes (ProgrammeName, LevelID, ProgrammeLeaderID, Description, Image) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ProgrammeName, $LevelID, $ProgrammeLeaderID, $Description, $imageName]);

header("Location: programmes_show.php");
exit;
?>