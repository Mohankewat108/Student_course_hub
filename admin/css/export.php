<?php
require_once 'includes/auth.php';

$programme_id = isset($_GET['programme_id']) ? (int)$_GET['programme_id'] : 0;

// Build query
$sql = "
    SELECT i.StudentName, i.Email, p.ProgrammeName, l.LevelName, i.RegisteredAt
    FROM InterestedStudents i
    JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
    JOIN Levels l ON p.LevelID = l.LevelID
";

if ($programme_id > 0) {
    $sql .= " WHERE i.ProgrammeID = $programme_id";
}

$sql .= " ORDER BY i.RegisteredAt DESC";

$students = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="interested_students_' . date('Y-m-d') . '.csv"');

// Create CSV file
$output = fopen('php://output', 'w');

// Add headers
fputcsv($output, ['Name', 'Email', 'Programme', 'Level', 'Registered Date']);

// Add data
foreach ($students as $student) {
    fputcsv($output, [
        
        $student['Email'],
        
        
    ]);
}

fclose($output);
exit;
?>