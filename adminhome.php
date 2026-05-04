<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f1f5f9;}
.topbar{position:fixed;top:0;left:0;right:0;height:60px;background:#1e3c72;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 25px;z-index:1000;}
.topbar h2{font-size:20px;}
.logout-btn{background:#ff5252;padding:8px 16px;color:white;border-radius:6px;text-decoration:none;font-size:14px;}
.logout-btn:hover{background:#e53935;}
.sidebar{position:fixed;top:60px;left:0;width:260px;height:calc(100vh - 60px);background:#1f2937;padding-top:20px;overflow-y:auto;}
.sidebar a{display:flex;align-items:center;gap:12px;padding:14px 25px;color:#cbd5e1;text-decoration:none;font-size:15px;transition:0.3s;}
.sidebar a i{width:20px;}
.sidebar a:hover,.sidebar a.active{background:#2563eb;color:white;border-left:5px solid #60a5fa;}
.main{margin-left:260px;padding:90px 30px 30px;}
.main h1{color:#1e293b;margin-bottom:10px;}
.main p{color:#64748b;}
.cards{margin-top:30px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:25px;}
.card{background:rgba(255,255,255,0.9);backdrop-filter:blur(10px);padding:25px;border-radius:14px;box-shadow:0 10px 25px rgba(0,0,0,0.1);transition:0.3s;cursor:pointer;text-align:center;text-decoration:none;color:inherit;}
.card:hover{transform:translateY(-8px);}
.card i{font-size:30px;color:#2563eb;margin-bottom:10px;}
.card h3{color:#1e293b;margin-bottom:6px;}
.card span{font-size:14px;color:#64748b;}
@media(max-width:768px){.sidebar{width:220px;}.main{margin-left:220px;}}
@media(max-width:600px){.sidebar{position:absolute;left:-260px;}.main{margin-left:0;}}
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <h2><i class="fa-solid fa-gauge"></i> Admin Dashboard</h2>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="admission.php" class="active"><i class="fa-solid fa-file-circle-check"></i> Admissions</a>
    <a href="add_student.php"><i class="fa-solid fa-user-plus"></i> Add Student</a>
    <a href="view_student.php"><i class="fa-solid fa-users"></i> View Student</a>
    <a href="admin_add_teacher.php"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</a>
    <a href="view_teacher.php"><i class="fa-solid fa-users-rectangle"></i> View Teacher</a>
    <a href="add_course.php"><i class="fa-solid fa-book-medical"></i> Add Course</a>
    <a href="view_course.php"><i class="fa-solid fa-book"></i> View Course</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>
    <p>Manage students, teachers, courses & admissions from one place.</p>

    <div class="cards">
        <a href="view_student.php" class="card">
            <i class="fa-solid fa-users"></i>
            <h3>Students</h3>
            <span>Manage student records</span>
        </a>

        <a href="view_teacher.php" class="card">
            <i class="fa-solid fa-chalkboard-user"></i>
            <h3>Teachers</h3>
            <span>Faculty information</span>
        </a>

        <a href="view_course.php" class="card">
            <i class="fa-solid fa-book"></i>
            <h3>Courses</h3>
            <span>Courses & syllabus</span>
        </a>

        <a href="admission.php" class="card">
            <i class="fa-solid fa-file-circle-check"></i>
            <h3>Admissions</h3>
            <span>New applications</span>
        </a>
    </div>
</div>

</body>
</html>
