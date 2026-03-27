<?php
require_once "programmes_dbconnection.php";

// Define the same constants as in programmes_insert.php
define('UPLOAD_SERVER_PATH', 'C:/xampp/htdocs/MyAssignment/uploads/');
define('UPLOAD_URL_PATH', '/MyAssignment/uploads/');

// TEMPORARY DEBUG - REMOVE AFTER FIXING
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: programmes_show.php");
    exit;
}

// Validate required fields
if (!isset($_POST['ProgrammeID']) || !is_numeric($_POST['ProgrammeID'])) {
    die("Invalid programme ID");
}

$ProgrammeID       = (int) $_POST['ProgrammeID'];
$ProgrammeName     = trim($_POST['ProgrammeName']);
$LevelID           = (int) $_POST['LevelID'];
$ProgrammeLeaderID = (int) $_POST['ProgrammeLeaderID'];
$Description       = trim($_POST['Description']);

// Validate required fields are not empty
if (empty($ProgrammeName) || $LevelID <= 0 || $ProgrammeLeaderID <= 0) {
    die("Please fill in all required fields");
}

try {
    // Keep existing image unless a new one is uploaded
    $stmt = $pdo->prepare("SELECT Image FROM programmes WHERE ProgrammeID = ?");
    $stmt->execute([$ProgrammeID]);
    $current = $stmt->fetch();
    
    if (!$current) {
        die("Programme not found");
    }
    
    $imageName = $current['Image'];

    // Handle file upload
    if (!empty($_FILES['Image']['name'])) {
        
        // Check for upload errors
        if ($_FILES['Image']['error'] !== UPLOAD_ERR_OK) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE => "File exceeds upload_max_filesize in php.ini",
                UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE in form",
                UPLOAD_ERR_PARTIAL => "File was only partially uploaded",
                UPLOAD_ERR_NO_FILE => "No file was uploaded",
                UPLOAD_ERR_NO_TMP_DIR => "Missing temporary folder",
                UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
                UPLOAD_ERR_EXTENSION => "File upload stopped by extension"
            ];
            
            $errorMessage = isset($uploadErrors[$_FILES['Image']['error']]) 
                ? $uploadErrors[$_FILES['Image']['error']] 
                : "Unknown upload error";
                
            die("Upload error: " . $errorMessage);
        }
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['Image']['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            die("Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.");
        }
        
        // Validate file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($_FILES['Image']['size'] > $maxSize) {
            die("File too large. Maximum size is 5MB.");
        }
        
        // Create directory if it doesn't exist (using absolute path)
        if (!is_dir(UPLOAD_SERVER_PATH)) {
            if (!mkdir(UPLOAD_SERVER_PATH, 0755, true)) {
                die("Failed to create upload directory. Path: " . UPLOAD_SERVER_PATH);
            }
        }
        
        // Check if directory is writable
        if (!is_writable(UPLOAD_SERVER_PATH)) {
            die("Upload directory is not writable. Check permissions for: " . UPLOAD_SERVER_PATH);
        }
        
        // Generate unique filename
        $extension = strtolower(pathinfo($_FILES['Image']['name'], PATHINFO_EXTENSION));
        $imageName = time() . "_" . uniqid() . "." . $extension;
        $uploadPath = UPLOAD_SERVER_PATH . $imageName;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['Image']['tmp_name'], $uploadPath)) {
            // Delete old image if it exists and is different
            if (!empty($current['Image']) && file_exists(UPLOAD_SERVER_PATH . $current['Image'])) {
                unlink(UPLOAD_SERVER_PATH . $current['Image']);
            }
        } else {
            $error = error_get_last();
            die("Failed to upload image. Error: " . ($error['message'] ?? 'Unknown error'));
        }
    }

    // Update the database
    $sql = "UPDATE programmes 
            SET ProgrammeName = ?, 
                LevelID = ?, 
                ProgrammeLeaderID = ?, 
                Description = ?, 
                Image = ? 
            WHERE ProgrammeID = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$ProgrammeName, $LevelID, $ProgrammeLeaderID, $Description, $imageName, $ProgrammeID]);
    
    if ($result) {
        header("Location: programmes_show.php?success=1");
        exit;
    } else {
        die("Failed to update programme");
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>