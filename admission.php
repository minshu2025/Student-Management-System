
<?php
require_once("db.php");
session_start();

/* Admin protection */
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if (!$conn) {
    die("Database connection failed");
}

$result = mysqli_query($conn, "SELECT * FROM admission ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admission Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#f4f6f9}

/* TOP BAR */
.topbar{
    height:60px;
    background:#9adcf0;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
}
.topbar h2{color:#0b3c5d;font-weight:600}
.logout{
    background:#1a237e;
    color:#fff;
    padding:8px 18px;
    border-radius:6px;
    text-decoration:none;
}

/* LAYOUT */
.container{display:flex}

/* SIDEBAR */
.sidebar{
    width:230px;
    background:#3e4a59;
    min-height:100vh;
    padding-top:20px;
}
.sidebar a{
    display:block;
    padding:14px 25px;
    color:#fff;
    text-decoration:none;
    font-size:15px;
}
.sidebar a:hover,
.sidebar a.active{
    background:#2c3744;
}

/* CONTENT */
.content{
    flex:1;
    padding:40px;
}

/* HEADING */
.content h1{
    text-align:center;
    color:#2196f3;
    margin-bottom:30px;
}

/* TABLE */
table{
    width:80%;
    margin:auto;
    border-collapse:collapse;
    background:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}
th,td{
    padding:14px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#f5f5f5;
    font-weight:600;
}
tr:hover{background:#f0f7ff}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <h2>Admin Dashboard</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="admission.php" class="active">Admission</a>
    <a href="#">Add Student</a>
    <a href="#">View Student</a>
    <a href="#">Add Teacher</a>
    <a href="#">View Teacher</a>
    <a href="#">Add Course</a>
    <a href="#">View Course</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">
    <h1>Applied For Admission</h1>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['message']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Applications Found</td></tr>";
        }
        ?>
    </table>
</div>

</div>
</body>
</html>
