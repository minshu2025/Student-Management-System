<?php
require_once(__DIR__ . "/db.php");
session_start();

/* ================= FETCH DATA ================= */
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    $result = mysqli_query($conn, "SELECT * FROM teacher WHERE id=$id");
    $data = mysqli_fetch_assoc($result);

    if(!$data){
        die("Teacher not found!");
    }
}

/* ================= UPDATE DATA ================= */
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    // old image fetch
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM teacher WHERE id=$id"));
    $image = $old['image'];

    // new image upload
    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    // update query
    $query = "UPDATE teacher 
              SET name='$name', description='$desc', image='$image' 
              WHERE id=$id";

    if(mysqli_query($conn, $query)){
        $_SESSION['popup'] = "Teacher updated successfully!";
        header("Location: view_teacher.php");
        exit();
    } else {
        die("Update failed: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Teacher</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:#f1f5f9;margin:0}
.form{margin-left:260px;padding:100px}
.card{background:white;padding:30px;border-radius:12px;max-width:500px}
input,textarea{width:100%;padding:10px;margin-bottom:12px}
button{background:#2563eb;color:white;padding:10px;border:none;width:100%}
</style>
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<div class="form">
<div class="card">

<h3>Edit Teacher</h3>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id'] ?>">

<input type="text" name="name" value="<?= $data['name'] ?>" required>

<textarea name="description"><?= $data['description'] ?></textarea>

<p>Current Image:</p>
<img src="uploads/<?= $data['image'] ?>" width="100">

<input type="file" name="image">

<button type="submit">Update</button>

</form>

</div>
</div>

</body>
</html>