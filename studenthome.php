<?php
session_start();

// Security check: only student can access
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Home</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background:#f4f4f4; text-align:center; padding:50px; }
        h1 { color:#1a237e; }
        a { text-decoration:none; color:white; background:#e53935; padding:8px 15px; border-radius:5px; }
        a:hover { background:#c62828; }
    </style>
</head>
<body>

<h1>Student Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['username']; ?></p>
<a href="logout.php">Logout</a>

</body>
</html>
