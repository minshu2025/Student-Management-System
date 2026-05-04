
<?php
require_once("db.php");
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.php");
    exit();
}


if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

// Handle form submission for Add or Update
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $id = $_POST['id'] ?? "";

    // Image handling
    $image_name = $_POST['current_image'] ?? "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $image_name = time()."_".basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image_name);
    }

    if($id){ // Update
        $stmt = $conn->prepare("UPDATE teacher SET name=?, description=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $description, $image_name, $id);
        $stmt->execute();
        $_SESSION['success'] = "Teacher updated successfully!";
    } else { // Add
        $stmt = $conn->prepare("INSERT INTO teacher (name, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $description, $image_name);
        $stmt->execute();
        $_SESSION['success'] = "Teacher added successfully!";
    }
    header("Location: admin_add_teacher.php");
    exit();
}

// Edit case
$edit = false;
if(isset($_GET['edit'])){
    $edit = true;
    $tid = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM teacher WHERE id=$tid");
    $teacher = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $edit ? "Edit Teacher" : "Add Teacher"; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f1f5f9;}
.sidebar{position:fixed;top:0;left:0;width:220px;height:100vh;background:#1f2937;padding-top:20px;}
.sidebar a{display:block;padding:12px 20px;color:#cbd5e1;text-decoration:none;font-size:15px;}
.sidebar a:hover,.sidebar a.active{background:#2563eb;color:white;}
.main{margin-left:220px;padding:40px;}
.card{background:white;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);max-width:600px;}
.card h2{color:#1a237e;margin-bottom:15px;}
.input-group{margin-bottom:15px;}
.input-group label{display:block;margin-bottom:6px;font-weight:600;}
input, textarea{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;}
button{padding:10px 20px;background:#1a237e;color:white;border:none;border-radius:6px;cursor:pointer;transition:0.3s;}
button:hover{background:#283593;}
.success{background:#4caf50;color:white;padding:10px;margin-bottom:10px;border-radius:6px;}
img.preview{max-width:100px;margin-top:10px;border-radius:6px;}
</style>
</head>
<body>

<div class="sidebar">
    <a href="admin_home.php">Dashboard</a>
    <a href="admin_add_teacher.php" class="active"><?php echo $edit ? "Edit Teacher" : "Add Teacher"; ?></a>
    <a href="view_teacher.php">View Teacher</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="card">
        <h2><?php echo $edit ? "Edit Teacher" : "Add Teacher"; ?></h2>

        <?php if(isset($_SESSION['success'])){
            echo "<div class='success'>".$_SESSION['success']."</div>";
            unset($_SESSION['success']);
        } ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $teacher['id'] ?? ''; ?>">
            <input type="hidden" name="current_image" value="<?php echo $teacher['image'] ?? ''; ?>">

            <div class="input-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $teacher['name'] ?? ''; ?>" required>
            </div>
            <div class="input-group">
                <label>Description</label>
                <textarea name="description" rows="3" required><?php echo $teacher['description'] ?? ''; ?></textarea>
            </div>
            <div class="input-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if(!empty($teacher['image'])) echo "<img src='uploads/".$teacher['image']."' class='preview'>"; ?>
            </div>
            <button type="submit" name="submit"><?php echo $edit ? "Update" : "Add"; ?> Teacher</button>
        </form>
    </div>
</div>

</body>
</html>
