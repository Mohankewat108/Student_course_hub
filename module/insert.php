<?php
require_once "db_connection.php";

if(isset($_POST["firstname"], $_POST["lastname"], $_POST["class"], $_POST["rollnumber"])){

$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$class = $_POST["class"];
$rollnumber = $_POST["rollnumber"];

$sql = "INSERT INTO mystudents(firstname, lastname, class, rollnumber)
VALUES(:firstname, :lastname, :class, :rollnumber)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
":firstname"=>$firstname,
":lastname"=>$lastname,
":class"=>$class,
":rollnumber"=>$rollnumber
]);

echo "Student added successfully";

header("location:show.php");}
