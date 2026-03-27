<?php
require_once "level_dbconnection.php";

if(isset($_POST["LevelName"])) {

    $LevelName = $_POST["LevelName"];

    $sql = "INSERT INTO levels(LevelName)
            VALUES (:LevelName)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "LevelName"=>$LevelName
    ]);

    header("Location: level_show.php");
    exit();
}
?>