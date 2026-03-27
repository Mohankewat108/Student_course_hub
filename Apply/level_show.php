<?php
require_once "level_dbconnection.php";

$sql = "SELECT * FROM levels";
$stmt = $pdo->query($sql);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

        <nav id="clzlogo">
            <img src="clzlogo.PNG" alt="" width="90px">
            <div class="wrap">
                <h1 class="zui">Gen Z</h1>
            </div>
            <section id="panne">
                <a href="courseList.php"><button class="dropdown">COURSES</button></a>
                <button class="dropdown">STUDY</button>
                <button class="dropdown">INTERNATIONAL</button>
                <button class="dropdown">RESEARCH</button> 
                <button class="dropdown">BUSINESS</button>
            </section>
        </nav>



    <div class="apply_container">
        <header class="apply_header">
            <a class="dropdown" href="level_show.php">Display Student</a>
            <a class="dropdown" href="level.html">New Record</a>
        </header>
    </div>

<table>
<tr>
<th>ID</th>
<th>Programme</th>
<th>Action</th>
</tr>

<?php foreach($records as $row): ?>

<tr>
<td><?= $row["LevelID"] ?></td>
<td><?= $row["LevelName"] ?></td>

<td>
<a href="level_edit.php?id=<?= $row["LevelID"] ?>">Edit</a> |
<a href="level_delete.php?id=<?= $row["LevelID"] ?>">Delete</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>