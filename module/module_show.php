<?php

require_once "module_dbconnection.php";

$sql = "SELECT
            md.ModuleDetailID,
            md.Module        AS ModuleName,
            md.ModuleDescription AS Description,
            md.ModuleYear,
            md.ModuleImage   AS Image,
            md.StaffName     AS ModuleLeaderName
        FROM moduledetails md
        ORDER BY md.ModuleDetailID ASC";

$records = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Module Management</title>
    <link rel="stylesheet" href="show.css">
</head>
<body>

<header>
    <a href="module_show.php">Display Records</a> |
    <a href="module_create.php">New Record</a>
</header>

<h1>Module Management System</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Leader</th>
        <th>Description</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($records as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['ModuleDetailID']) ?></td>
            <td><?= htmlspecialchars($row['ModuleName']) ?></td>
            <td><?= htmlspecialchars($row['ModuleLeaderName']) ?></td>
            <td><?= htmlspecialchars($row['Description']) ?></td>
            <td>
                <?php if (!empty($row['Image'])): ?>
                    <!-- ✅ Load from central uploads folder -->
                   <img src="/MyAssignment/uploads/<?= rawurlencode($row['Image']) ?>" width="80">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td>
                <a href="module_edit.php?id=<?= $row['ModuleDetailID'] ?>">Edit</a> |
                <a href="module_delete.php?id=<?= $row['ModuleDetailID'] ?>"
                onclick="return confirm('Delete this module?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>