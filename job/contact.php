<?php
session_start();
include '../components/connect.php';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    try {
        $query = "SELECT * FROM `users` WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $name = $user['name'];
        }
        else {
            $name = '';
        }
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
else {
    $user_id = '';
    $name = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <div id="menu-btn" class="fas fa-bars-staggered"></div>
            <a href="index.html" class="logo"><i class="fas fa-briefcase"></i>JobHunt.</a>
            <nav class="navbar">
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="jobs.php">All Jobs</a>
                <a href="contact.php">Contact Us</a>
                <a href="login.php">Account</a>
            </nav>
            <a href="#" class="btn" style="margin-top: 0;">Post Job</a>
        </section>
    </header>

    <div class="section-title">Contact US</div>
    <section class="contact">
        <div class="box-container">
            <div class="box">
                <i class="fas fa-phone"></i>
                <a href="Tel: 1234567890">123-456-7890</a>
                <a href="Tel: 1112223333">111-222-3333</a>
            </div>
            <div class="box">
                <i class="fas fa-envelope"></i>
                <a href="Mail to: berutoruto139@gmail.com">berutoruto139@gmail.com</a>
                <a href="Mail to: armin108@gmail.com">armin108@gmail.com</a>
            </div>
            <div class="box">
                <i class="fas fa-map-marker-alt"></i>
                <a href="#">Flat No. 1, A-1 Building, Mayur Vihar, Delhi, India</a>
            </div>
        </div>
        <form action="" method="post">
            <h3>Drop Your Message</h3>
            <div class="flex">
                <div class="box">
                    <p>Name <span>*</span></p>
                    <input type="text" name="name" required maxlength="20" placeholder="Enter Your Name" class="input">
                </div>
                <div class="box">
                    <p>Email <span>*</span></p>
                    <input type="email" name="email" required maxlength="50" placeholder="Enter Your Email" class="input">
                </div>
                <div class="box">
                    <p>Number <span>*</span></p>
                    <input type="number" name="number" required min="0" max="9999999999" required maxlength="20" placeholder="Enter Your Number" class="input">
                </div>
                <div class="box">
                    <p>Role <span>*</span></p>
                    <select name="role" required class="input">
                        <option value="employee">Job Seeker(employee)</option>
                        <option value="employeer">Job Provider(employeer)</option>
                    </select>
                </div>
            </div>
            <p>Message <span>*</span></p>
            <textarea name="message" class="input" required maxlength="1000" placeholder="Enter Your Message" cols="30" rows="10"></textarea>
            <input type="submit" value="Send Message" name="send" class="btn">
        </form>
    </section>

    <footer class="footer">
        <section class="grid">
            <div class="box">
                <h3>Quick Links</h3>
                <a href="index.html"><i class = "fas fa-angle-right"></i>Home</a>
                <a href="about.html"><i class = "fas fa-angle-right"></i>About</a>
                <a href="jobs.html"><i class = "fas fa-angle-right"></i>All Jobs</a>
                <a href="contact.html"><i class = "fas fa-angle-right"></i>Contact Us</a>
                <a href="#"><i class="fas fa-angle-right"></i>Filter Search</a>
            </div>
            <div class="box">
                <h3>Extra Links</h3>
                <a href="#"><i class = "fas fa-angle-right"></i>Account</a>
                <a href="login.html"><i class = "fas fa-angle-right"></i>Login</a>
                <a href="register.html"><i class = "fas fa-angle-right"></i>Register</a>
                <a href="#"><i class = "fas fa-angle-right"></i>Post Job</a>
                <a href="#"><i class="fas fa-angle-right"></i>Dashboard</a>
            </div>
            <div class="box">
                <h3>Follow Us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i>Facebook</a>
                <a href="#"><i class="fab fa-twitter"></i>Twitter</a>
                <a href="#"><i class="fab fa-instagram"></i>Instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i>Linkedin</a>
                <a href="#"><i class="fab fa-youtube"></i>YouTube</a>
            </div>
        </section>
        <div class="credit">&copy; Copyright @ 2023 by <span>Jai Pandey</span> | All Rights Reserved!</div>
    </footer>
    <script src="script.js"></script>
</body>
</html>