<?php
require_once "programmes_dbconnection.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: programmes_show.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM programmes WHERE ProgrammeID = ?");
$stmt->execute([$id]);
$programme = $stmt->fetch();

if (!$programme) {
    die("Programme not found.");
}

$levels = $pdo->query("SELECT LevelID, LevelName FROM levels ORDER BY LevelID")->fetchAll();
$staff  = $pdo->query("SELECT StaffID, Name FROM staff ORDER BY Name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Programme</title>
    <link rel="stylesheet" href="show.css">
</head>
<body>

<nav>
    <a href="programmes_show.php">Display Programmes</a> |
    <a href="programmes_add.php">Add Programme</a>
</nav>

<h1>Edit Programme</h1>

<form action="programmes_update.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="ProgrammeID" value="<?= $programme['ProgrammeID'] ?>">

    <label>Programme Name</label><br>
    <input type="text" name="ProgrammeName"
           value="<?= htmlspecialchars($programme['ProgrammeName']) ?>" required><br><br>

    <label>Level</label><br>
    <select name="LevelID" required>
        <option value="">-- Select Level --</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= $level['LevelID'] ?>"
                <?= ($level['LevelID'] == $programme['LevelID']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Programme Leader</label><br>
    <select name="ProgrammeLeaderID" required>
        <option value="">-- Select Leader --</option>
        <?php foreach ($staff as $member): ?>
            <option value="<?= $member['StaffID'] ?>"
                <?= ($member['StaffID'] == $programme['ProgrammeLeaderID']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($member['Name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Description</label><br>
    <textarea name="Description"><?= htmlspecialchars($programme['Description']) ?></textarea><br><br>

    <label>Current Image</label><br>
    <?php if (!empty($programme['Image'])): ?>
        <img src="uploads/<?= htmlspecialchars($programme['Image']) ?>" width="100"><br>
        <small><?= htmlspecialchars($programme['Image']) ?></small><br><br>
    <?php else: ?>
        No image.<br><br>
    <?php endif; ?>

    <label>New Image <small>(leave blank to keep current)</small></label><br>
    <input type="file" name="Image" accept="image/*"><br><br>

    <button type="submit">Save Changes</button>
    <a href="programmes_show.php">Cancel</a>

</form>

</body>
</html>