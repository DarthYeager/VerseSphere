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
    <title>View Company</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <div id="menu-btn" class="fas fa-bars-staggered"></div>
            <a href="index.php" class="logo"><i class="fas fa-briefcase"></i>JobHunt.</a>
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

    <section class="view-company">
        <h1 class="heading">Company Details</h1>
        <div class="details">
            <div class="info">
                <img src="html5.png" alt="">
                <h3>IT Infosys Co.</h3>
                <p><i class="fas fa-map-marker-alt"></i>Mumbai, India</p>
            </div>
            <div class="description">
                <h3>About Company</h3>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusantium fugiat sint sapiente saepe unde eum aliquam quod quo, odit ad laudantium delectus? Rem, sit distinctio alias ipsum nihil vero aspernatur?</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur deleniti eveniet eius vitae laudantium sapiente repellendus reiciendis, totam saepe quis.</p>
            </div>
            <ul>
                <li>3 jobs posted</li>
                <li>Established at 21-05-2004</li>
                <li>253 working employees</li>
            </ul>
        </div>
    </section>

    <section class="jobs-container">
        <h1 class="heading">Jobs they offer</h1>
        <div class="box-container">
            <div class="box">
                <div class="company">
                    <img src="html5.png" alt="">
                    <div>
                        <h3>IT Infosys Co.</h3>
                        <p>2 Days Ago</p>
                    </div>
                </div>
                <h3 class="job-title">Senior Web Developer</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>10k-25k</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Part-Time</span></p>
                    <p><i class="fas fa-clock"></i> <span>Day Shift</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
            <div class="box">
                <div class="company">
                    <img src="css-3.png" alt="">
                    <div>
                        <h3>IT Infosys Co.</h3>
                        <p>2 Days Ago</p>
                    </div>
                </div>
                <h3 class="job-title">Qualified Developer</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>9000</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Full-Time</span></p>
                    <p><i class="fas fa-clock"></i> <span>Flexible Shifts</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
            <div class="box">
                <div class="company">
                    <img src="java-script.png" alt="">
                    <div>
                        <h3>IT Infosys Co.</h3>
                        <p>Posted Today</p>
                    </div>
                </div>
                <h3 class="job-title">JavaScript Developer</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>10k-25k</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Internship</span></p>
                    <p><i class="fas fa-clock"></i> <span>Night Shift</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
        </div>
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