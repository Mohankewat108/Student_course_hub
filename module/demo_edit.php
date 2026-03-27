<?php

require_once "db_connection.php";

if(isset($_POST["firstname"])){

   $id = $_POST["id"];
   $firstname= $_POST["firstname"];
   $lastname =  $_POST["lastname"];
   $class = $_POST["class"];
   $rollnumber = $_POST["rollnumber"];

   $sql = "UPDATE mystudents SET firstname='$firstname', 
   lastname='$lastname', class='$class', 
   Rollnumber='$rollnumber' WHERE id = '$id'";

   $pdo->query($sql);
   header("location: show.php");
}

$id = $_GET["id"];

$sql = "SELECT * FROM  mystudents WHERE id= $id";
//-> is callled object operator

$stmt = $pdo->query($sql);
$row = $stmt->fetch();

?>

<!DOCTYPE html>
<html>
<head>
<title>School Management</title>
<link rel="stylesheet" href="databasePractice_in-table.css">
</head>
<body>
<header>
<a href="show.php">Display Record</a>
<a href="create_student.html">New Record</a></header><br><br>

<form   method="post">

<label>First Name</label>
<input type="text" name="firstname" value="<?php echo $row["firstname"] ?>"><br><br>

<label>Last Name</label>
<input type="text" name="lastname" value="<?php echo $row["lastname"]?>"><br><br>

<label>Class</label>
<input type="text" name="class" value="<?php echo $row["class"]?>"><br><br>

<label>Roll Number</label>
<input type="text" name="rollnumber" value="<?php echo $row["rollnumber"]?>"><br><br>

<input type="hidden" name="id" value="<?php echo $row["id"]?>">

<input type="submit" value="Update">

</form>

</body>
</html>