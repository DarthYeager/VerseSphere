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
    <title>View Job</title>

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

    <section class="job-details">
        <h1 class="heading">Job Details</h1>
        <div class="details">
            <div class="job-info">
                <h3>Senior Web Designer</h3>
                <a href="view_company.html">IT Infosys Co.</a>
                <p><i class="fas fa-map-marker-alt"></i>Mumbai, India</p>
            </div>
            <div class="basic-details">
                <h3>Salary</h3>
                <p>10000 - 25000 per month</p>
                <h3>Benefits</h3>
                <p>Work from Home, Health Insurance</p>
                <h3>Job Type</h3>
                <p>Part-Time</p>
                <h3>Schedule</h3>
                <p>Day Shift</p>
            </div>
            <ul>
                <h3>Requirements</h3>
                <li>Education: <span>Graduate</span></li>
                <li>Age: <span>25+</span></li>
                <li>Language: <span>Hindi, English</span></li>
                <li>Experience: <span>3+ Years</span></li>
            </ul>
            <ul>
                <h3>Qualifications</h3>
                <li>Bachelor's (Preferred)</li>
                <li>PHP: 1 year (Preferred)</li>
                <li>Web Design : 1 year (Preffered)</li>
                <li>WordPress : 1 year (Preffered)</li>
                <li>Total Work: 3 years (Required)</li>
            </ul>
            <ul>
                <h3>Skills</h3>
                <li>html5 and css3</li>
                <li>javascript</li>
                <li>node.js</li>
                <li>react.js</li>
                <li>php</li>
                <li>mysql</li>
            </ul>
            <div class="description">
                <h3>Job Description</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam sunt, veritatis eos distinctio in laudantium nostrum cum necessitatibus beatae vitae laboriosam maxime libero unde explicabo aliquid architecto eius provident ex accusantium dolor delectus eaque excepturi consequuntur! Dolorem deleniti, aut dolore beatae repellendus velit quae a, exercitationem, explicabo optio ratione suscipit.</p>
                <ul>
                    <li>Hiring 2 candidate for this role</li>
                    <li>posted 2 days ago</li>
                </ul>
            </div>
            <form action="" method="post" class="flex-btn">
                <input type="submit" value="Apply Now" name="apply" class="btn">
                <button type="submit" class="save"><i class="fas fa-heart"></i><span>Save Job</span></button>
            </form>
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