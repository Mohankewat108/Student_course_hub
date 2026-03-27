<?php
// staff_delete.php
require_once __DIR__ . "/config.php";

// Validate ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: staff_show.php");
    exit;
}

$id = (int) $_GET['id'];

try {
    // FIX: was querying 'staff' table with 'Image' column
    // Correct table is moduledetails, correct column is StaffImage
    $stmt = $pdo->prepare("SELECT StaffImage FROM moduledetails WHERE ModuleDetailID = ?");
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        // Record not found — redirect gracefully
        header("Location: staff_show.php?success=deleted");
        exit;
    }

    // Delete the image file from the server if it exists
    // FIX: was $staff['Image'] — correct key is StaffImage
    if (!empty($record['StaffImage'])) {
        $imagePath = UPLOAD_SERVER_PATH . $record['StaffImage'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // FIX: was deleting from 'staff' table using 'StaffID'
    // Correct table is moduledetails, correct column is ModuleDetailID
    $stmt = $pdo->prepare("DELETE FROM moduledetails WHERE ModuleDetailID = ?");
    $stmt->execute([$id]);

    header("Location: staff_show.php?success=deleted");
    exit;

} catch (PDOException $e) {
    die("Delete failed: " . htmlspecialchars($e->getMessage()));
}
?>