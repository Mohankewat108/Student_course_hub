<?php
require_once "programmes_dbconnection.php";

$levels = $pdo->query("SELECT LevelID, LevelName FROM levels ORDER BY LevelID")->fetchAll();
$staff  = $pdo->query("SELECT StaffID, Name FROM staff ORDER BY Name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Programme</title>
    <link rel="stylesheet" href="show.css">
</head>
<body>
    

<nav>
    <a href="programmes_show.php">Display Programmes</a> |
    <a href="programmes_add.php">Add Programme</a>
</nav>

<h1>Add Programme</h1>

<form action="programmes_insert.php" method="POST" enctype="multipart/form-data">

    <label>Programme Name</label><br>
    <input type="text" name="ProgrammeName" required><br><br>

    <label>Level</label><br>
    <select name="LevelID" required>
        <option value="">-- Select Level --</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= $level['LevelID'] ?>">
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Programme Leader</label><br>
    <select name="ProgrammeLeaderID" required>
        <option value="">-- Select Leader --</option>
        <?php foreach ($staff as $member): ?>
            <option value="<?= $member['StaffID'] ?>">
                <?= htmlspecialchars($member['Name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Description</label><br>
    <textarea name="Description"></textarea><br><br>

    <label>Image</label><br>
    <input type="file" name="Image" accept="image/*"><br><br>

    <button type="submit">Add Programme</button>

</form>
</body>
</html>