
<?php
require_once("db.php");
session_start();

// Check if student is logged in
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'student'){
    header("Location: login.php");
    exit();
}


if(!$conn){
    die("Database Connection Failed: ".mysqli_connect_error());
}

$username = $_SESSION['username'];

// Fetch current user data
$stmt = $conn->prepare("SELECT email, phone, password FROM user WHERE username=? AND usertype='student'");
$stmt->bind_param("s",$username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile
$success = $error = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $stmt_update = $conn->prepare("UPDATE user SET email=?, phone=?, password=? WHERE username=? AND usertype='student'");
    $stmt_update->bind_param("ssss", $email, $phone, $password, $username);

    if($stmt_update->execute()){
        $success = "Profile updated successfully!";
        // refresh user data
        $user['email'] = $email;
        $user['phone'] = $phone;
        $user['password'] = $password;
    } else {
        $error = "Failed to update profile. Try again!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:#f1f5f9;margin:0;}
.sidebar{position:fixed;top:0;left:0;width:220px;height:100vh;background:#1f2937;padding-top:20px;}
.sidebar a{display:block;padding:12px 20px;color:#cbd5e1;text-decoration:none;font-size:15px;}
.sidebar a:hover{background:#2563eb;color:white;}
.main{margin-left:220px;padding:40px;}
.card{background:white;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.08);max-width:600px;}
.card h2{color:#1a237e;margin-bottom:15px;}
input{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ccc;border-radius:6px;font-size:16px;}
button{padding:12px;width:100%;background:#1a237e;color:white;border:none;border-radius:6px;cursor:pointer;font-size:16px;}
button:hover{background:#283593;}
.success{background:#4caf50;color:white;padding:10px;margin-bottom:15px;border-radius:6px;text-align:center;}
.error{background:#f44336;color:white;padding:10px;margin-bottom:15px;border-radius:6px;text-align:center;}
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
        <h2>Update Profile</h2>

        <?php if($success!=""){ echo "<div class='success'>$success</div>"; } ?>
        <?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

            <label>Password</label>
            <input type="text" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" required>

            <button type="submit">Update</button>
        </form>
    </div>
</div>

</body>
</html>
