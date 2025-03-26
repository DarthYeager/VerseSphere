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
    <title>Home</title>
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
    <div class="home-container">
        <section class="home">
            <form action="" method="post">
                <h3>Find Your Next Job</h3>
                <p>Job Title<span>*</span></p>
                <input type="text" name="title" placeholder="keyword, category or company" required maxlength="20" class="input">
                <p>Job Location</p>
                <input type="text" name="location" placeholder="city, state or country" required maxlength="50" class="input">
                <input type="submit" value="search job" name="search" class="btn">
            </form>
        </section>
    </div>
    <section class="category">
        <h1 class="heading">Job Categories</h1>
        <div class="box-container">
            <a href="#" class="box">
                <i class="fas fa-code"></i>
                <div>
                    <h3>Development</h3>
                    <span>2200 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-pen"></i>
                <div>
                    <h3>Designer</h3>
                    <span>500 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-chalkboard-user"></i>
                <div>
                    <h3>Teacher</h3>
                    <span>1500 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-bullhorn"></i>
                <div>
                    <h3>Marketing</h3>
                    <span>1200 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-headset"></i>
                <div>
                    <h3>Service</h3>
                    <span>3100 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-wrench"></i>
                <div>
                    <h3>Engineer</h3>
                    <span>400 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-hand-holding-dollar"></i>
                <div>
                    <h3>Finance</h3>
                    <span>1000 Jobs</span>
                </div>
            </a>
            <a href="#" class="box">
                <i class="fas fa-person-digging"></i>
                <div>
                    <h3>Labour</h3>
                    <span>400 Jobs</span>
                </div>
            </a>
        </div>
    </section>

    <section class="jobs-container">
        <h1 class="heading">Latest Jobs</h1>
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
                        <h3>All Media ITD</h3>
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
                        <h3>Software Solutions</h3>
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
            <div class="box">
                <div class="company">
                    <img src="sass.png" alt="">
                    <div>
                        <h3>IT World</h3>
                        <p>19 Days Ago</p>
                    </div>
                </div>
                <h3 class="job-title">Junior Front-End</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>20k-50k</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Contract</span></p>
                    <p><i class="fas fa-clock"></i> <span>Fixed Shift</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
            <div class="box">
                <div class="company">
                    <img src="jquery.png" alt="">
                    <div>
                        <h3>Info Statics</h3>
                        <p>2 Days Ago</p>
                    </div>
                </div>
                <h3 class="job-title">Junior Assistant</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>5000</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Temparary</span></p>
                    <p><i class="fas fa-clock"></i> <span>Flexible Shifts</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
            <div class="box">
                <div class="company">
                    <img src="php.png" alt="">
                    <div>
                        <h3>Mass Idea</h3>
                        <p>2 Days Ago</p>
                    </div>
                </div>
                <h3 class="job-title">PHP Developer</h3>
                <p class="location"><i class="fas fa-map-marker-alt"></i> <span>Mumbai,India</span></p>
                <div class="tags">
                    <p><i class="fas fa-indian-rupee-sign"></i> <span>30k-1Lakh</span></p>
                    <p><i class="fas fa-briefcase"></i> <span>Fresher</span></p>
                    <p><i class="fas fa-clock"></i> <span>Fixed Shift</span></p>
                </div>
                <div class="flex-btn">
                    <a href="view_jobs.html" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="jobs.html" class="btn">View All</a>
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