<?php

require_once "apply_dbconnection.php";

$id = $_GET["id"];

$sql = "DELETE FROM interestedstudents WHERE InterestID =?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("location: apply_show.php");
exit;
?>