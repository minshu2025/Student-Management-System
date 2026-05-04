
<?php
require_once("db.php");
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['id'])){
    $id = $_POST['id'];
   
    if(!$conn){ die("Database Connection Failed: ".mysqli_connect_error()); }

    $delete = mysqli_query($conn, "DELETE FROM user WHERE id='$id' AND usertype='student'");
    if($delete){
        $_SESSION['popup'] = "Student deleted successfully!";
    } else {
        $_SESSION['popup'] = "Failed to delete student!";
    }
    header("Location: view_student.php");
    exit();
} else {
    header("Location: view_student.php");
    exit();
}
?>
