<?php
// staff_show.php
require_once __DIR__ . "/config.php";

// Read success message from URL safely
$success = $_GET['success'] ?? '';

$sql = "SELECT 
            md.ModuleDetailID,
            md.StaffImage,
            md.StaffName,
            md.StaffDescription
        FROM moduledetails md 
        ORDER BY md.ModuleDetailID ASC";

$records = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Members</title>
    <link rel="stylesheet" href="../module/show.css">

</head>
<body>
    <div class="container">
        <h1>👥 Staff Members</h1>

        <?php if ($success === 'added'): ?>
            <div class="success-message">✅ Staff member added successfully!</div>
        <?php elseif ($success === 'updated'): ?>
            <div class="success-message">✅ Staff member updated successfully!</div>
        <?php elseif ($success === 'deleted'): ?>
            <div class="success-message">✅ Staff member deleted successfully!</div>
        <?php endif; ?>

        <div class="header-actions">
            <div>
                <!-- FIX: was count($staffMembers) — $staffMembers was never defined -->
                <strong>Total Staff: <?= count($records) ?></strong>
            </div>
            <a href="staff.php" class="add-btn">➕ Add New Staff</a>
        </div>

        <?php if (empty($records)): ?>
            <div class="empty-message">
                No staff members found. Click "Add New Staff" to create one.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $staff): ?>
                        <tr>
                            <!-- FIX: was $row['ModuleDetailID'] — loop variable is $staff, not $row -->
                            <td><?= htmlspecialchars($staff['ModuleDetailID']) ?></td>

                            <!-- FIX: image block was reading $staff['Image'] — correct key is StaffImage -->
                            <td>
                                <?php
                                $image = $staff['StaffImage'] ?? '';
                                if (!empty($image)):
                                    $imageUrl = '../uploads/' . rawurlencode($image);
                                    $imagePath = UPLOAD_SERVER_PATH . $image;
                                    $imageExists = file_exists($imagePath);
                                ?>
                                    <?php if ($imageExists): ?>
                                        <!-- FIX: alt was $staff['Name'] — correct key is StaffName -->
                                        <img src="<?= $imageUrl ?>"
                                             alt="<?= htmlspecialchars($staff['StaffName']) ?>"
                                             class="table-image"
                                             onerror="this.style.border='2px solid red';">
                                        <div class="filename"><?= htmlspecialchars($image) ?></div>
                                    <?php else: ?>
                                        <div class="no-image">
                                            File Missing<br>
                                            <small><?= htmlspecialchars($image) ?></small>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="no-image">No Image</div>
                                <?php endif; ?>
                            </td>

                            <!-- FIX: was $staff['Name'] — correct key is StaffName -->
                            <td><strong><?= htmlspecialchars($staff['StaffName'] ?? 'No Name') ?></strong></td>

                            <!-- FIX: was $staff['Description'] — correct key is StaffDescription -->
                            <td class="description-cell">
                                <?php
                                $desc = $staff['StaffDescription'] ?? 'No description available';
                                echo nl2br(htmlspecialchars($desc));
                                ?>
                            </td>

                            <!-- FIX 1: was nested <td> inside <td> — invalid HTML removed
                                 FIX 2: links pointed to module_edit/delete.php — corrected to staff_edit/delete.php
                                 FIX 3: was $row['ModuleDetailID'] — changed to $staff['ModuleDetailID'] -->
                            <td>
                                <div class="action-buttons">
                                    <a href="staff_edit.php?id=<?= $staff['ModuleDetailID'] ?>" class="edit-btn">✏️ Edit</a>
                                    <a href="staff_delete.php?id=<?= $staff['ModuleDetailID'] ?>"
                                       class="delete-btn"
                                       onclick="return confirm('Are you sure you want to delete this staff member?')">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>