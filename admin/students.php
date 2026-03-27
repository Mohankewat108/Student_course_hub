<?php
require_once 'includes/auth.php';

// Get filter
$programme_id = isset($_GET['programme_id']) ? (int)$_GET['programme_id'] : 0;

// Build query
$sql = "
    SELECT i.*, p.ProgrammeName, p.LevelID, l.LevelName
    FROM InterestedStudents i
    JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
    JOIN Levels l ON p.LevelID = l.LevelID
";

if ($programme_id > 0) {
    $sql .= " WHERE i.ProgrammeID = $programme_id";
}

$sql .= " ORDER BY i.RegisteredAt DESC";

$students = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Get all programmes for filter
$programmes = $pdo->query("
    SELECT p.*, l.LevelName 
    FROM Programmes p
    JOIN Levels l ON p.LevelID = l.LevelID
    ORDER BY l.LevelName, p.ProgrammeName
")->fetchAll(PDO::FETCH_ASSOC);

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM InterestedStudents WHERE InterestID = ?");
    $stmt->execute([$id]);
    header('Location: students.php?deleted=1' . ($programme_id ? "&programme_id=$programme_id" : ''));
    exit;
}

// Handle delete all duplicates
if (isset($_POST['clean_duplicates'])) {
    $pdo->exec("
        DELETE i1 FROM InterestedStudents i1
        INNER JOIN InterestedStudents i2 
        WHERE i1.InterestID > i2.InterestID 
        AND i1.Email = i2.Email 
        AND i1.ProgrammeID = i2.ProgrammeID
    ");
    header('Location: students.php?cleaned=1' . ($programme_id ? "&programme_id=$programme_id" : ''));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interested Students - Admin Panel</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="admin-header">
        <h1>Student Course Hub - Admin Panel</h1>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?> | 
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>
    
    <div class="admin-nav">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="programmes.php">Programmes</a></li>
            <li><a href="modules.php">Modules</a></li>
            <li><a href="staff.php">Staff</a></li>
            <li><a href="students.php" class="active">Interested Students</a></li>
        </ul>
    </div>
    
    <div class="admin-container">
        <?php if (isset($_GET['deleted'])): ?>
            <div class="success">Student record deleted successfully</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['cleaned'])): ?>
            <div class="success">Duplicate entries removed successfully</div>
        <?php endif; ?>
        
        <div class="action-bar">
            <h2>Interested Students</h2>
            <div>
                <a href="export.php?programme_id=<?= $programme_id ?>" class="btn btn-success">Export CSV</a>
                <form method="POST" style="display: inline;" onsubmit="return confirm('Remove all duplicate email entries?');">
                    <input type="hidden" name="clean_duplicates" value="1">
                    <button type="submit" class="btn btn-warning">Clean Duplicates</button>
                </form>
            </div>
        </div>
        
        <div class="filter-box" style="margin-bottom: 1rem;">
            <form method="GET" action="">
                <label for="programme_id">Filter by Programme:</label>
                <select name="programme_id" id="programme_id" onchange="this.form.submit()">
                    <option value="0">All Programmes</option>
                    <?php foreach ($programmes as $prog): ?>
                        <option value="<?= $prog['ProgrammeID'] ?>" <?= $programme_id == $prog['ProgrammeID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prog['ProgrammeName']) ?> (<?= $prog['LevelName'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Programme</th>
                    <th>Level</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= $student['InterestID'] ?></td>
                    <td><?= htmlspecialchars($student['StudentName']) ?></td>
                    <td><?= htmlspecialchars($student['Email']) ?></td>
                    <td><?= htmlspecialchars($student['ProgrammeName']) ?></td>
                    <td><?= htmlspecialchars($student['LevelName']) ?></td>
                    <td><?= $student['RegisteredAt'] ?></td>
                    <td>
                        <a href="?delete=<?= $student['InterestID'] ?>&programme_id=<?= $programme_id ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Delete this registration?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($students)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No students found</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>