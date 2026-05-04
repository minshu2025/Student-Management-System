<?php
session_start();

// session error read & unset immediately
$error = "";
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // show only once
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Student Info System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:linear-gradient(to right,#8fd3f4,#84fab0);height:100vh;display:flex;justify-content:center;align-items:center;}
.login-wrapper{background:white;padding:40px 50px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.2);width:100%;max-width:400px;}
.login-wrapper h2{text-align:center;margin-bottom:25px;color:#1a237e;}
.input-group{position:relative;margin-bottom:25px;}
.input-group input{width:100%;padding:12px;border-radius:8px;border:1px solid #ccc;font-size:16px;outline:none;}
.input-group label{position:absolute;left:12px;top:12px;color:#aaa;pointer-events:none;transition:0.3s;font-size:16px;}
.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label{top:-10px;left:10px;background:white;padding:0 5px;font-size:12px;color:#1a237e;}
button{width:100%;padding:12px;background:#1a237e;color:white;font-size:16px;border:none;border-radius:8px;cursor:pointer;transition:0.3s;}
button:hover{background:#283593;}
.error-box{background:#f44336;color:white;text-align:center;padding:10px;border-radius:6px;margin-bottom:20px;font-weight:600;}
.register{margin-top:15px;text-align:center;}
.register a{color:#1a237e;text-decoration:none;font-weight:bold;}
.register a:hover{text-decoration:underline;}
</style>
</head>
<body>

<div class="login-wrapper">
<h2>Login</h2>

<?php if($error!=""){ ?>
<div class="error-box"><?php echo $error; ?></div>
<?php } ?>

<form action="login_check.php" method="POST">
<div class="input-group">
    <input type="text" name="username" placeholder=" " required>
    <label>Username</label>
</div>

<div class="input-group">
    <input type="password" name="password" placeholder=" " required>
    <label>Password</label>
</div>

<button type="submit">Login</button>
<p class="register">Don't have an account? <a href="#">Register</a></p>
</form>
</div>

</body>
</html>
