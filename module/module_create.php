<?php
require_once "module_dbconnection.php";

$staff = $pdo->query("SELECT StaffID, Name FROM staff ORDER BY Name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Module</title>
    <link rel="stylesheet" href="show.css">
</head>
<body>

<header>
    <a href="module_show.php">Display Records</a> |
    <a href="module_create.php">New Record</a>
</header>

<h1>Add New Module</h1>

<form method="POST" action="module_insert.php" enctype="multipart/form-data">

    <label>Module Name</label><br>
    <input type="text" name="ModuleName" required><br><br>

    <label>Module Leader</label><br>
    <select name="ModuleLeaderID" required>
        <option value="">-- Select Leader --</option>
        <?php foreach ($staff as $member): ?>
            <option value="<?= $member['StaffID'] ?>">
                <?= htmlspecialchars($member['Name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Description</label><br>
    <textarea name="Description" rows="4" cols="40"></textarea><br><br>

    <label>Upload Image</label><br>
    <input type="file" name="Image" accept="image/*"><br><br>

    <input type="submit" value="Save Module">

</form>

</body>
</html>