<?php
session_start();

// Check if student is logged in
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'student'){
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f1f5f9;}
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:220px;
    height:100vh;
    background:#1f2937;
    padding-top:20px;
}
.sidebar a{
    display:block;
    padding:12px 20px;
    color:#cbd5e1;
    text-decoration:none;
    font-size:15px;
}
.sidebar a:hover{
    background:#2563eb;
    color:white;
}
.main{
    margin-left:220px;
    padding:40px;
}
.card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    max-width:600px;
}
.card h2{
    color:#1a237e;
    margin-bottom:15px;
}
</style>
</head>
<body>

<div class="sidebar">
    <a href="student_dashboard.php">Dashboard</a>
    <a href="student_profile.php">Profile</a>
    <a href="#">Courses</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="card">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>This is your student dashboard. Here you can view your profile, courses, and other important information.</p>
    </div>
</div>

</body>
</html>
