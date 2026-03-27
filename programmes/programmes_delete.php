<?php
require_once "programmes_dbconnection.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: programmes_show.php");
    exit;
}

$id = (int) $_GET['id'];

// Delete related rows in programmemodules first
$stmt = $pdo->prepare("DELETE FROM programmemodules WHERE ProgrammeID = ?");
$stmt->execute([$id]);

// Now safe to delete the programme
$stmt = $pdo->prepare("DELETE FROM programmes WHERE ProgrammeID = ?");
$stmt->execute([$id]);

header("Location: programmes_show.php");
exit;
?>