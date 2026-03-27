<?php
require_once "level_dbconnection.php";

/* ---------- UPDATE RECORD ---------- */
if(isset($_POST["LevelName"])) {

    $LevelID = $_POST["LevelID"];
    $LevelName = $_POST["LevelName"];

    $sql = "UPDATE levels 
            SET LevelName = :LevelName
            WHERE LevelID = :LevelID";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "LevelName" => $LevelName,
        "LevelID" => $LevelID
    ]);

    header("Location: level_show.php");
    exit();
}


/* ---------- GET RECORD FOR EDIT ---------- */
if(!isset($_GET["id"])) {
    die("No ID provided");
}

$LevelID = $_GET["id"];

$sql = "SELECT * FROM levels WHERE LevelID = :LevelID";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "LevelID" => $LevelID
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$row){
    die("Programme not found");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level</title>
    <link rel="stylesheet" href="style.css">
</head>
<>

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

<form method="post">
<fieldset class="apply_insert">
    <label for="LevelName">Programme Name</label>
    <input type="text" id="LevelName" name="LevelName" value="<?php echo $row["LevelName"]; ?>"required>

<br><br>

<input 
type="hidden"
name="LevelID"
value="<?php echo $row["LevelID"]; ?>">

<button type="submit">Update</button>

</fieldset>


</form>
</div>

</body>
</html>