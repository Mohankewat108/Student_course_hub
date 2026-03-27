<?php
// staff_insert.php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $staffName   = trim($_POST["Name"]);
    $description = trim($_POST["description"]);
    $imageName   = null;

    $errors = [];
    if (empty($staffName))   $errors[] = "Staff name is required";
    if (empty($description)) $errors[] = "Description is required";

    // Handle image upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES["image"]["type"];
        $fileSize = $_FILES["image"]["size"];
        
        if ($fileSize > 5 * 1024 * 1024) {
            $errors[] = "File size too large. Maximum size is 5MB.";
        }
        
        if (in_array($fileType, $allowedTypes)) {
            $temp      = $_FILES["image"]["tmp_name"];
            $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $imageName = time() . "_" . uniqid() . "." . $extension;
            $uploadPath = UPLOAD_SERVER_PATH . $imageName;
            
            if (move_uploaded_file($temp, $uploadPath)) {
                chmod($uploadPath, 0644);
            } else {
                $errors[] = "Error uploading image. Check folder permissions.";
                $imageName = null;
            }
        } else {
            $errors[] = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        }
    } else {
        $errors[] = "Image is required";
    }

    if (empty($errors)) {
        try {
            // ✅ FIX: correct table (moduledetails) and correct column names
            $sql  = "INSERT INTO moduledetails (StaffName, StaffDescription, StaffImage) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$staffName, $description, $imageName])) {
                header("Location: staff_show.php?success=added");
                exit;
            } else {
                $errors[] = "Database error: Failed to insert record";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    // ... error display HTML stays the same
}
?>