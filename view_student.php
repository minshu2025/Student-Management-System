
<?php
require_once("db.php");
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.php");
    exit();
}


if(!$conn){ die("Database Connection Failed"); }

$sql = "SELECT id, username, password, email, phone FROM user WHERE usertype='student'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>View Students</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:#f1f5f9;margin:0}
.container{margin-left:240px;padding:40px}
table{width:100%;background:white;border-collapse:collapse;border-radius:10px;overflow:hidden}
th,td{padding:12px;border-bottom:1px solid #ddd}
th{background:#1a237e;color:white}
.edit{background:#2563eb;color:white;padding:6px 10px;border-radius:5px;text-decoration:none}
.delete{background:#e53935;color:white;padding:6px 10px;border:none;border-radius:5px;cursor:pointer}
</style>
<script>
function confirmDelete(){ return confirm("Are you sure you want to delete this student?"); }
</script>
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<div class="container">
<h2>View Students</h2>

<?php
if(isset($_SESSION['popup'])){
    echo "<script>alert('".$_SESSION['popup']."');</script>";
    unset($_SESSION['popup']);
}
if(isset($_SESSION['msg'])){
    echo "<script>alert('".$_SESSION['msg']."');</script>";
    unset($_SESSION['msg']);
}
?>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Password</th>
<th>Email</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['password']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>
<a class="edit" href="update_student.php?id=<?php echo $row['id']; ?>">Edit</a>
<form action="delete.php" method="POST" style="display:inline" onsubmit="return confirmDelete()">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button class="delete">Delete</button>
</form>
</td>
</tr>
<?php
    }
}else{
    echo "<tr><td colspan='6'>No Students Found</td></tr>";
}
?>
</table>
</div>
</body>
</html>
