
<?php
require_once("db.php");
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype']!='admin'){
    header("Location: login.php"); exit();
}

$result=mysqli_query($conn,"SELECT * FROM teacher");

$popup="";
if(isset($_SESSION['popup'])){
    $popup=$_SESSION['popup'];
    unset($_SESSION['popup']);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>View Teachers</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:#f1f5f9;margin:0}
.container{margin-left:260px;padding:90px 30px}
table{width:100%;background:white;border-radius:12px;overflow:hidden}
th{background:#2563eb;color:white;padding:12px}
td{padding:12px;text-align:center;border-bottom:1px solid #eee}
img{border-radius:6px}
.btn{padding:6px 14px;border-radius:6px;color:white;text-decoration:none;font-size:14px}
.edit{background:#16a34a}
.delete{background:#dc2626}
.actions{display:flex;gap:10px;justify-content:center}
.popup{
    background:#16a34a;
    color:white;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
}
</style>
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<div class="container">
<h2>Teachers</h2>

<?php if($popup!=""){ ?>
<div class="popup"><?= $popup ?></div>
<?php } ?>

<table>
<tr>
<th>ID</th><th>Name</th><th>Description</th><th>Image</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['description'] ?></td>
<td><img src="uploads/<?= $row['image'] ?>" width="60"></td>
<td>
<div class="actions">
<a href="edit_teacher.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
<a href="delete_teacher.php?id=<?= $row['id'] ?>" class="btn delete"
onclick="return confirm('Delete this teacher?')">Delete</a>
</div>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
