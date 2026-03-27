<?php
require_once 'includes/auth.php';

// Get counts for dashboard
$programmes_count = $pdo->query("SELECT COUNT(*) FROM collegeprogrammes")->fetchColumn();
$modules_count = $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();

$students_count = $pdo->query("SELECT COUNT(*) FROM InterestedStudents")->fetchColumn();

// Get recent interested students
$stmt = $pdo->query("
    SELECT i.*, p.ProgrammeName 
    FROM InterestedStudents i
    JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
    ORDER BY i.RegisteredAt DESC
    LIMIT 5
");
$recent_students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="../module/show.css">
</head>
<body>
    <div class="admin-header">
        <h1>Student Course Hub - Admin Panel</h1><br>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?> | 
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </div>
    
    <div class="admin-nav">
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="../programmes/programmes_show.php">Programmes</a></li>
            <li><a href="../module/module_show.php">Modules</a></li>
            <li><a href="../staff/staff_show.php">Staff</a></li>
            <li><a href="students.php">Interested Students</a></li>
        </ul>
    </div>
    
    <div class="admin-container">
        <h2>Dashboard</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Programmes</h3>
                <div class="number"><?= $programmes_count ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Modules</h3>
                <div class="number"><?= $modules_count ?></div>
            </div>
            

            
            <div class="stat-card">
                <h3>Interested Students</h3>
                <div class="number"><?= $students_count ?></div>
            </div>
        </div>
        
        <h3>Recent Student Registrations</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Programme</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['StudentName']) ?></td>
                    <td><?= htmlspecialchars($student['Email']) ?></td>
                    <td><?= htmlspecialchars($student['ProgrammeName']) ?></td>
                    <td><?= $student['RegisteredAt'] ?></td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($recent_students)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No recent registrations</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>