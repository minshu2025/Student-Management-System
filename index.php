<?php
session_start();
if (isset($_SESSION['msg'])) {
    echo "<p style='color:green; text-align:center;'>".$_SESSION['msg']."</p>";
    unset($_SESSION['msg']); // message auto remove
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Information System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<header>
    <div class="nav-container">
        <h2 class="logo">StudentInformationSystem</h2>
        <nav>
            <a href="#">Home</a>
            <a href="#">Contact</a>
            <a href="#">Admission</a>
            <a class="btn-login" href="login.php">Login</a>

        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-overlay">
        <h1>We Teach Students With Care</h1>
        <p>Shaping Future With Quality Education</p>
    </div>
</section>

<!-- ABOUT -->
<section class="about">
    <div class="about-container">
        <img src="playground.jpg" alt="Campus">
        <div class="about-text">
            <h2>Welcome to Student Information System</h2>
            <p>
                Our institution is committed to academic excellence and holistic development.
                We empower students with skills, values, and confidence to succeed in a
                competitive global environment through modern education practices.
            </p>
        </div>
    </div>
</section>

<!-- TEACHERS -->
<section class="teachers">
    <h2 class="section-title">Our Teachers</h2>

    <div class="teacher-cards">
        <div class="teacher-card">
            <img src="teacher1.png" alt="">
            <h3>Senior Faculty</h3>
            <p>Highly experienced educators shaping bright minds.</p>
        </div>

        <div class="teacher-card">
            <img src="teacher2.png" alt="">
            <h3>Creative Mentor</h3>
            <p>Encouraging innovation and critical thinking.</p>
        </div>

        <div class="teacher-card">
            <img src="teacher3.png" alt="">
            <h3>Academic Expert</h3>
            <p>Focused on excellence and student success.</p>
        </div>
    </div>
</section>

<!-- COURSES -->
<section class="courses">
    <h2 class="section-title">Our Courses</h2>

    <div class="course-cards">
        <div class="course-card">
            <img src="web-development.png">
            <h3>Web Development</h3>
        </div>

        <div class="course-card">
            <img src="graphic_design.png">
            <h3>Graphics Design</h3>
        </div>

        <div class="course-card">
            <img src="digital_marketing.png">
            <h3>Digital Marketing</h3>
        </div>
    </div>
</section>

<!-- ADMISSION -->
<section class="admission">
    <h2 class="section-title">Admission Form</h2>

    <form action="data_check.php" method="POST" class="admission-form">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <textarea name="message" placeholder="Your Message"></textarea>
    <button type="submit" name="apply">Apply Now</button>
</form>




</section>

<!-- FOOTER -->
<footer>
    <p>© 2025 All Rights Reserved | Web Tech Knowledge</p>
</footer>

</body>
</html>
