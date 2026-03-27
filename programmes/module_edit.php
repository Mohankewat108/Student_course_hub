<?php

require_once "module_dbconnection.php";

$id = $_GET['id'];

/* get module data */

$sql = "SELECT * FROM modules WHERE ModuleID=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$module = $stmt->fetch();

/* get staff list */
$sql2 = "SELECT StaffID, Name FROM staff";
$stmt2 = $pdo->query($sql2);
$leaders = $stmt2->fetchAll();



?>

<h2>Edit Module</h2>

<form method="POST" action="module_update.php" enctype="multipart/form-data">
<input type="hidden" name="ModuleID" value="<?= $module['ModuleID'] ?>">

Module Name<br>
<input type="text" name="ModuleName" value="<?= $module['ModuleName'] ?>"><br><br>

Module Leader<br>
<select name="ModuleLeaderID">

<?php foreach($leaders as $leader): ?>

<option value="<?= $leader['StaffID'] ?>"
<?php if($leader['StaffID']==$module['ModuleLeaderID']) echo "selected"; ?>>

<?= $leader['Name'] ?>

</option>
<?php endforeach; ?>
</select>

<br><br>
Description<br>
<textarea name="Description"><?= $module['Description'] ?></textarea>

<br><br>
Image<br>
<input type="file" name="Image">

<br><br>
<input type="submit" value="Update">
</form>