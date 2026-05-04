
<?php
require_once("db.php");

if (!$conn) {
    die("Database Connection Failed");
}

if (isset($_POST['apply'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO admission (name, email, phone, message)
            VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('✅ Application Submitted Successfully!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Database Error!');
              </script>";
    }
}
?>
