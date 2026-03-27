<?php
// staff_edit.php
require_once __DIR__ . "/config.php";

$errors = [];

// Validate ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: staff_show.php");
    exit;
}

$id = (int) $_GET['id'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staffName        = trim($_POST["StaffName"] ?? '');
    $staffDescription = trim($_POST["StaffDescription"] ?? '');

    // Validate inputs
    if ($staffName === '') {
        $errors[] = "Staff name cannot be empty.";
    }
    if ($staffDescription === '') {
        $errors[] = "Description cannot be empty.";
    }

    // Fetch current record to get existing image
    $stmt = $pdo->prepare("SELECT * FROM moduledetails WHERE ModuleDetailID = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$current) {
        header("Location: staff_show.php");
        exit;
    }

    // Default to keeping the existing image
    $imageName = $current['StaffImage'] ?? '';

    // Handle new image upload if provided
    if (isset($_FILES['StaffImage']) && $_FILES['StaffImage']['error'] === 0 && !empty($_FILES['StaffImage']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $fileType     = $_FILES['StaffImage']['type'];
        $fileSize     = $_FILES['StaffImage']['size'];

        if ($fileSize > 5 * 1024 * 1024) {
            $errors[] = "File size too large. Maximum size is 5MB.";
        } elseif (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        } else {
            // Create upload folder if it doesn't exist
            if (!is_dir(UPLOAD_SERVER_PATH)) {
                mkdir(UPLOAD_SERVER_PATH, 0777, true);
            }

            // Generate a unique filename
            $extension = pathinfo($_FILES['StaffImage']['name'], PATHINFO_EXTENSION);
            $newImageName = time() . "_" . uniqid() . "." . $extension;
            $uploadPath   = UPLOAD_SERVER_PATH . $newImageName;

            if (move_uploaded_file($_FILES['StaffImage']['tmp_name'], $uploadPath)) {
                // Delete the old image file if it exists
                if (!empty($current['StaffImage']) && file_exists(UPLOAD_SERVER_PATH . $current['StaffImage'])) {
                    unlink(UPLOAD_SERVER_PATH . $current['StaffImage']);
                }
                chmod($uploadPath, 0644);
                $imageName = $newImageName;
            } else {
                $errors[] = "Failed to upload image. Please try again.";
            }
        }
    }

    // If no errors, update the database
    if (empty($errors)) {
        try {
            $sql  = "UPDATE moduledetails SET StaffName = ?, StaffDescription = ?, StaffImage = ? WHERE ModuleDetailID = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$staffName, $staffDescription, $imageName, $id]);

            header("Location: staff_show.php?success=updated");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

// Load the existing record to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM moduledetails WHERE ModuleDetailID = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header("Location: staff_show.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff Member</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
            font-size: 2em;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover { text-decoration: underline; }
        .error-box {
            background: #fed7d7;
            color: #c53030;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .error-box ul {
            margin-top: 8px;
            margin-left: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 600;
        }
        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        .current-image {
            margin: 10px 0;
            padding: 15px;
            background: #f7fafc;
            border-radius: 8px;
            text-align: center;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            margin-bottom: 8px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .current-image p {
            font-size: 13px;
            color: #718096;
        }
        .hint {
            font-size: 13px;
            color: #718096;
            margin-top: 5px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .update-btn, .cancel-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .update-btn {
            background: #4299e1;
            color: white;
        }
        .update-btn:hover { background: #3182ce; }
        .cancel-btn {
            background: #a0aec0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cancel-btn:hover { background: #718096; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Staff Member</h1>

        <a href="staff_show.php" class="back-link">← Back to Staff List</a>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="staff_edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label for="StaffName">Staff Name:</label>
                <!-- FIX: was $row['Name'] — correct column is StaffName -->
                <input type="text" id="StaffName" name="StaffName"
                       value="<?= htmlspecialchars($row['StaffName'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="StaffDescription">Description:</label>
                <!-- FIX: was $row['Description'] — correct column is StaffDescription -->
                <textarea id="StaffDescription" name="StaffDescription" required><?= htmlspecialchars($row['StaffDescription'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Current Image:</label>
                <div class="current-image">
                    <?php
                    // FIX: was $row['Image'] — correct column is StaffImage
                    $currentImage = $row['StaffImage'] ?? '';
                    if (!empty($currentImage)):
                        $imagePath  = UPLOAD_SERVER_PATH . $currentImage;
                        $imageUrl   = '../uploads/' . rawurlencode($currentImage);
                    ?>
                        <?php if (file_exists($imagePath)): ?>
                            <img src="<?= $imageUrl ?>" alt="Current staff image">
                        <?php else: ?>
                            <p>⚠️ Image file not found on server.</p>
                        <?php endif; ?>
                        <p><?= htmlspecialchars($currentImage) ?></p>
                    <?php else: ?>
                        <p>No image currently uploaded.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <!-- FIX: input name was 'image' — changed to 'StaffImage' to match PHP handler above -->
                <label for="StaffImage">Upload New Image (optional):</label>
                <input type="file" id="StaffImage" name="StaffImage" accept="image/*">
                <p class="hint">Leave empty to keep the current image. Max size: 5MB. Allowed: JPG, PNG, GIF, WEBP.</p>
            </div>

            <div class="button-group">
                <button type="submit" class="update-btn">💾 Update Staff</button>
                <a href="staff_show.php" class="cancel-btn">Cancel</a>
            </div>

        </form>
    </div>
</body>
</html>