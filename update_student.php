
<?php
require_once("db.php");
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype']!='admin'){
    header("Location: login.php");
    exit();
}


if(!$conn){ die("DB Error"); }

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM user WHERE id='$id' AND usertype='student'");
$data = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD']=="POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    $update = mysqli_query($conn,"
        UPDATE user 
        SET username='$username', password='$password', email='$email', phone='$phone' 
        WHERE id='$id'
    ");

    if($update){
        $_SESSION['popup'] = "Student updated successfully!";
    } else {
        $_SESSION['popup'] = "Update failed!";
    }
    header("Location: view_student.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Update Student</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{background:#f1f5f9; font-family:Poppins,sans-serif; margin:0;}
.wrapper{margin-left:240px; padding:60px;}
.card{background:#ffffff; max-width:600px; padding:35px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.08);}
.card h2{margin-bottom:25px; color:#1e293b;}
.form-group{margin-bottom:18px;}
label{display:block; font-size:14px; margin-bottom:6px; color:#475569;}
input{width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; font-size:15px;}
.actions{display:flex; justify-content:flex-end; gap:12px; margin-top:25px;}
.btn{padding:10px 22px; border:none; border-radius:8px; font-size:14px; cursor:pointer;}
.update{background:#2563eb; color:white;}
.cancel{background:#e5e7eb; color:#111827; text-decoration:none; display:flex; align-items:center;}
.update:hover{background:#1d4ed8;}
.cancel:hover{background:#d1d5db;}
</style>
</head>
<body>
<?php include("admin_sidebar.php"); ?>
<div class="wrapper">
<div class="card">
<h2>Update Student</h2>
<form method="POST">
<div class="form-group">
<label>Username</label>
<input type="text" name="username" value="<?php echo $data['username']; ?>" required>
</div>
<div class="form-group">
<label>Password</label>
<input type="text" name="password" value="<?php echo $data['password']; ?>" required>
</div>
<div class="form-group">
<label>Email</label>
<input type="email" name="email" value="<?php echo $data['email']; ?>" required>
</div>
<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" value="<?php echo $data['phone']; ?>" required>
</div>
<div class="actions">
<a href="view_student.php" class="btn cancel">Cancel</a>
<button class="btn update">Update</button>
</div>
</form>
</div>
</div>
</body>
</html>
