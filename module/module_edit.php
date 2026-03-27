<?php
require_once "module_dbconnection.php";

$errors = [];

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: module_show.php");
    exit;
}

$id = (int) $_GET['id'];

// ── STEP 1: Fetch the module row FIRST ──
$stmt = $pdo->prepare("SELECT * FROM moduledetails WHERE ModuleDetailID = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    header("Location: module_show.php");
    exit;
}

// ── STEP 2: Handle form submission ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $Module            = trim($_POST['Module'] ?? '');
    $ModuleDescription = trim($_POST['ModuleDescription'] ?? '');
    $ModuleYear        = trim($_POST['ModuleYear'] ?? '');

    // Validate
    if ($Module === '') {
        $errors[] = "Module name cannot be empty.";
    }
    if ($ModuleDescription === '') {
        $errors[] = "Module description cannot be empty.";
    }
    if ($ModuleYear === '' || !is_numeric($ModuleYear)) {
        $errors[] = "Module year must be a valid number.";
    }

    // Keep old image by default
    $imageName = $row['ModuleImage'] ?? '';

    // Handle image upload if a new file was chosen
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && !empty($_FILES['image']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $fileType     = $_FILES['image']['type'];
        $fileSize     = $_FILES['image']['size'];

        if ($fileSize > 5 * 1024 * 1024) {
            $errors[] = "File size too large. Maximum is 5MB.";
        } elseif (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        } else {
            if (!is_dir(UPLOAD_SERVER_PATH)) {
                mkdir(UPLOAD_SERVER_PATH, 0777, true);
            }
            $extension  = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newName    = time() . '_' . uniqid() . '.' . $extension;
            $uploadPath = UPLOAD_SERVER_PATH . $newName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Delete old image file
                $oldImage = $row['ModuleImage'] ?? '';
                if (!empty($oldImage) && file_exists(UPLOAD_SERVER_PATH . $oldImage)) {
                    unlink(UPLOAD_SERVER_PATH . $oldImage);
                }
                chmod($uploadPath, 0644);
                $imageName = $newName;
            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }

    // ── STEP 3: If no errors, update moduledetails ────────────
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE moduledetails 
                SET Module = ?, ModuleDescription = ?, ModuleImage = ?, ModuleYear = ?
                WHERE ModuleDetailID = ?
            ");
            $stmt->execute([$Module, $ModuleDescription, $imageName, $ModuleYear, $id]);

            header("Location: module_show.php?success=updated");
            exit;

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Module</title>
    <link rel="stylesheet" href="all.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            height: 120px;
            resize: vertical;
        }
        .btn-submit {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-submit:hover {
            background: #45a049;
        }
        .btn-cancel {
            background: #aaa;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
            text-decoration: none;
        }
        .error {
            background: #ffeeee;
            color: red;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .current-image {
            margin-bottom: 10px;
        }
        .current-image img {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    
<div class="form-container">
    <h2>Edit Module</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<form method="POST" action="module_edit.php?id=<?= $id ?>" enctype="multipart/form-data">

        <div class="form-group">
            <label>Module Name</label>
            <input type="text" name="Module" value="<?= htmlspecialchars($_POST['Module'] ?? $row['Module']) ?>">
        </div>

        <div class="form-group">
            <label>Module Description</label>
            <textarea name="ModuleDescription"><?= htmlspecialchars($_POST['ModuleDescription'] ?? $row['ModuleDescription']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Module Year</label>
            <input type="number" name="ModuleYear" value="<?= htmlspecialchars($_POST['ModuleYear'] ?? $row['ModuleYear']) ?>">
        </div>

        <div class="form-group">
            <label>Module Image</label>
            <?php if (!empty($row['ModuleImage'])): ?>
                <div class="current-image">
                    <p>Current image:</p>
                    <img src="/MyAssignment/uploads/<?= htmlspecialchars($row['ModuleImage']) ?>" alt="Current module image">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
            <small>Leave blank to keep the current image.</small>
        </div>

        <button type="submit" class="btn-submit">Update Module</button>
        <a href="module_show.php" class="btn-cancel">Cancel</a>

    </form>
</div>
</body>
</html>