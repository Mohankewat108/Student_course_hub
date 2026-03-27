<?php

require_once "apply_dbconnection.php";

if(isset($_POST["ProgrammeID"])) {
    $id = $_POST["InterestID"];
    $ProgrammeID = $_POST["ProgrammeID"];
    $StudentName = $_POST["StudentName"];
    $Email = $_POST["Email"];

    $sql = "UPDATE interestedstudents
    SET ProgrammeID='$ProgrammeID', 
    StudentName='$StudentName', 
    Email='$Email'
    WHERE InterestID = '$id'";
 
    $pdo->query($sql);
    header("location: apply_show.php");
    exit;
}


$id = $_GET["id"];
$sql = "SELECT * FROM interestedstudents WHERE InterestID = $id";
//-> object operator symbol

$stmt =$pdo->query($sql);

$row = $stmt->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply</title>
    <link rel="stylesheet" href="show.css">
</head>
<body>

    <div class="apply_container">
        <header class="apply_header">
            <a class="dropdown" href="apply_show.php">Display Student</a>
            <a class="dropdown" href="apply.php">New Record</a>
        </header>

<form method="post">

    <fieldset class="apply_insert">

        <legend>Apply for Programme</legend><br>

    <label for="ProgrammeID">Programme Name</label>
    <input type="text" placeholder="Programme Name" id="ProgrammeID" name="ProgrammeID" value="<?php echo $row["ProgrammeID"]?>"><br><br>

    <label for="StudentName">Your Name</label>
    <input type="text" placeholder="Full name" id="StudentName" name="StudentName" value="<?php echo $row["StudentName"]?>"><br><br>

    <label for="Email">Email</label>
    <input type="email" placeholder="Example@gmail.com" id="Email" name="Email" value="<?php echo $row["Email"]?>"><br><br>

    <input type="hidden" name="InterestID" value="<?php echo $row["InterestID"] ?>">

    <input type="Submit" value="Update">


    </fieldset>
</form>


    
</body>
</html>