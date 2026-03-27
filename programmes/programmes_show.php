<?php
require_once "programmes_dbconnection.php";

define('UPLOAD_URL_PATH', '/MyAssignment/uploads/');

$sql = "SELECT
            p.ProgrammeID,
            p.ProgrammeName,
            l.LevelName,
            s.Name AS LeaderName,
            s.image AS LeaderImage,
            p.Description,
            p.Image
        FROM programmes p
        JOIN levels l ON p.LevelID = l.LevelID
        JOIN staff s ON p.ProgrammeLeaderID = s.StaffID
        ORDER BY p.ProgrammeID DESC";

$records = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Programmes</title>
    <link rel="stylesheet" href="show.css">
    
</head>
<body>

<nav>
    <h1>Programmes Management</h1>
    <a href="../all_p/all.php">➕ Add Programme</a> |
    <a href="programmes_show.php">🔄 Refresh</a>
</nav>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Programme</th>
            <th>Level</th>
            <th>Leader</th>
            <th>Leader Photo</th>
            <th>Programme Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($records)): ?>
            <tr><td colspan="7" style="text-align: center;">No programmes found.</td></tr>
        <?php else: ?>
            <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['ProgrammeID']) ?></td>
                    <td><?= htmlspecialchars($row['ProgrammeName']) ?></td>
                    <td><?= htmlspecialchars($row['LevelName']) ?></td>
                    <td><?= htmlspecialchars($row['LeaderName']) ?></td>
                    <td>
                        <?php if (!empty($row['LeaderImage'])): ?>
                        <img src="<?= UPLOAD_URL_PATH . rawurlencode($row['LeaderImage']) ?>" class="leader-img" width="200">                        <?php else: ?>
                            No Photo
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($row['Image'])): ?>
                            <img src="<?= UPLOAD_URL_PATH . rawurlencode($row['Image']) ?>" class="programme-img" width="200">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="programmes_edit.php?id=<?= $row['ProgrammeID'] ?>">✏️ Edit</a> |
                        <a href="programmes_delete.php?id=<?= $row['ProgrammeID'] ?>"
                           onclick="return confirm('Delete this programme?')">🗑️ Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>