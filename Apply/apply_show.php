<?php

require_once "apply_dbconnection.php";



$sql = "SELECT
            i.InterestID,
            i.StudentName,
            p.ProgrammeName,
            i.Email,
            i.RegisteredAt 
        FROM interestedStudents i
        JOIN programmes p ON i.ProgrammeID = p.ProgrammeID
        ORDER BY i.RegisteredAt DESC";

$stmt= $pdo->query($sql);
$records = $stmt->fetchAll();

$stmt2 = $pdo->query("SELECT COUNT(*) AS total FROM interestedstudents");
$record2 = $stmt2->fetch(PDO::FETCH_ASSOC);
$totalStudents = $record2['total'];



$page = <<<page

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Programme</title>
<link rel="stylesheet" href="show.css">
</head>
<body>

     <h1 style="text-align: center;">Application Form Of Students</h1>
    <div class="apply_container">
        <header class="apply_header">
            <a class="dropdown" href="apply_show.php">Display Student</a>
        </header>
     </div>  
     <strong>Total Students: {$totalStudents}</strong><br>
      <table border="1">
      <tr>
<th>InterestedID</th>
<th>Programme Applied</th>
<th>StudentName</th>
<th>Email</th>
<th>RegisteredAt</th>
<th>Action</th>



</tr>

page;

echo $page;

foreach($records as $student){

echo "<tr>

<td>{$student['InterestID']}</td>
<td>{$student['ProgrammeName']}</td>
<td>{$student['StudentName']}</td>
<td>{$student['Email']}</td>
<td>{$student['RegisteredAt']}</td>
<td>
 <!-- Withdraw button with confirmation --> 
</tr>";

}

echo "</table>
</body>
</html>";