require_once("db.php");
<?php
session_start();
if($_SESSION['usertype']!='admin'){ header("Location: login.php"); exit(); }


$id=$_GET['id'];
$success=$error="";

$student=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM user WHERE id='$id'"));

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];

    $check=mysqli_query($conn,
    "SELECT * FROM user WHERE (username='$username' OR email='$email') AND id!='$id'");
    if(mysqli_num_rows($check)>0){
        $error="Username or Email already exists!";
    }else{
        mysqli_query($conn,
        "UPDATE user SET username='$username',password='$password',
         email='$email',phone='$phone' WHERE id='$id'");
        $success="Updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<?php include('admin_sidebar.php'); ?>
<div style="margin-left:240px;padding:40px;">
<h2>Edit Student</h2>
<?php if($success) echo "<p style='color:green'>$success</p>"; ?>
<?php if($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
<input name="username" value="<?= $student['username'] ?>"><br><br>
<input name="password" value="<?= $student['password'] ?>"><br><br>
<input name="email" value="<?= $student['email'] ?>"><br><br>
<input name="phone" value="<?= $student['phone'] ?>"><br><br>
<button>Update</button>
</form>
</div>
</body>
</html>
