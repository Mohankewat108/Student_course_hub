<?php
require_once "level_dbconnection.php";

if(!isset($_GET["id"])) {
    die("No ID provided");
}

$LevelID = $_GET["id"];

/* delete modules first */
$sql1 = "DELETE FROM programmemodules 
         WHERE ProgrammeID IN (
             SELECT ProgrammeID FROM programmes 
             WHERE LevelID = :LevelID
         )";

$stmt1 = $pdo->prepare($sql1);
$stmt1->execute([
    "LevelID" => $LevelID
]);

/* delete programmes */
$sql2 = "DELETE FROM programmes 
         WHERE LevelID = :LevelID";

$stmt2 = $pdo->prepare($sql2);
$stmt2->execute([
    "LevelID" => $LevelID
]);

/* delete level */
$sql3 = "DELETE FROM levels 
         WHERE LevelID = :LevelID";

$stmt3 = $pdo->prepare($sql3);
$stmt3->execute([
    "LevelID" => $LevelID
]);

header("Location: level_show.php");
exit();
?>