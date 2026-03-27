<?php

require_once "apply_dbconnection.php";

if(isset($_POST["ProgrammeID"], $_POST["StudentName"], $_POST["Email"])){

$ProgrammeID = $_POST["ProgrammeID"];
$StudentName = $_POST["StudentName"];
$Email = $_POST["Email"];

$sql = "INSERT INTO InterestedStudents
(ProgrammeID, StudentName, Email)
VALUES (:ProgrammeID, :StudentName, :Email)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
":ProgrammeID"=>$ProgrammeID,
":StudentName"=>$StudentName,
":Email"=>$Email
]);

echo "<script>
alert('✅ You applied successfully!');
window.location.href='apply.php';
</script>";

}
?>