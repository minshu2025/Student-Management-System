require_once("db.php");
<?php
session_start();

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM teacher WHERE id=$id");
$_SESSION['popup']="Teacher deleted successfully!";
header("Location: view_teacher.php");
exit();
?>
