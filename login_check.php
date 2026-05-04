
<?php
require_once("db.php");
session_start();


$username = $_POST['username'];
$password = $_POST['password'];

// Prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM user WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 1){
    $row = $res->fetch_assoc();
    $_SESSION['username'] = $row['username'];
    $_SESSION['usertype'] = $row['usertype'];

    if($row['usertype'] == "admin") {
        header("Location: adminhome.php"); // Redirect admin to adminhome.php
        exit();
    } else {
        header("Location: student_dashboard.php"); // Student dashboard
        exit();
    }
} else {
    $_SESSION['error'] = "Invalid credentials or account deleted!";
    header("Location: login.php");
    exit();
}
?>
