<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.php");
    exit();
}

$host="localhost";
$user="root";
$password="";
$db="schoolproject";
$conn = mysqli_connect("127.0.0.1", "root", "", "schoolproject", 3307);
if(!$conn){ die("Database Connection Failed: ".mysqli_connect_error()); }

$success = $error = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT id FROM user WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $error = "Student already exists with this username or email!";
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO user (username,password,email,phone,usertype) VALUES (?, ?, ?, ?, 'student')");
        $stmt_insert->bind_param("ssss", $username, $password, $email, $phone);
        if($stmt_insert->execute()){
            $success = "Student added successfully!";
        } else {
            $error = "Something went wrong. Try again!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif; margin:0; background:#f1f5f9;}
.container{margin-left:240px; padding:50px;}
form{background:white;padding:25px;border-radius:10px;max-width:500px; position:relative;}
input,textarea{width:100%;padding:10px;margin-bottom:15px;border-radius:6px;border:1px solid #ccc;}
button{background:#1a237e;color:white;padding:12px;width:100%;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#283593;}
.success, .error{padding:10px;margin-bottom:15px;text-align:center;border-radius:6px;position:relative;}
.success{background:#4caf50;color:white;}
.error{background:#f44336;color:white;}
</style>
<script>
window.onload = function(){
    setTimeout(function(){
        var msg = document.querySelector('.success, .error');
        if(msg) msg.style.display='none';
    }, 3000);
}
</script>
</head>
<body>
<?php include('admin_sidebar.php'); ?>
<div class="container">
<h2>Add Student</h2>
<?php if($success!=""){ echo "<div class='success'>$success</div>"; } ?>
<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<button type="submit">Add Student</button>
</form>
</div>
</body>
</html>
