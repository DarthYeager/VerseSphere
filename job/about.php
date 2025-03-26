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
    <title>About</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <header class="header">
        <section class="flex">
            <div id="menu-btn" class="fas fa-bars-staggered"></div>
            <a href="index.html" class="logo"><i class="fas fa-briefcase"></i>JobHunt.</a>
            <nav class="navbar">
                <a href="index.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="jobs.html">All Jobs</a>
                <a href="contact.html">Contact Us</a>
                <a href="login.html">Account</a>
            </nav>
            <a href="#" class="btn" style="margin-top: 0;">Post Job</a>
        </section>
    </header>

    <div class="section-title">About Us</div>

    <section class="about">
        <img src="Hiring.jpg" alt="">
        <div class="box">
            <h3>Why Choose Us?</h3>
            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum cumque beatae et nulla tempora corporis assumenda incidunt voluptatum dolorum ea magnam quidem magni voluptates, nam a veniam perferendis dolore totam error quaerat sit velit rerum tenetur consequatur. Soluta repellendus nostrum facilis labore sit consequatur, provident, cumque, consectetur delectus iusto quisquam.</p>
            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quaerat, officiis natus laboriosam accusantium praesentium deleniti adipisci velit at earum voluptas fuga repudiandae hic, dicta dolorem fugit? Quam aperiam tenetur sint?</p>
            <a href="contact.html" class="btn">Contact Us</a>
        </div>
    </section>

    <div class="section-title">Top Reviews</div>
    <section class="reviews">
        <div class="box-container">
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3 class="title">Amazing Results</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>Web Designer</span>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="title">Easy to use</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>PHP Developer</span>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="title">Got Selected</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>Junior Assistant</span>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3 class="title">Nice Experience</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>Programmer</span>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="title">Wide Range</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>Teacher</span>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="title">Super Results</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum velit veniam qui nam, architecto aliquid.</p>
                <div class="user">
                    <img src="person.png" alt="">
                    <div>
                        <h3>XYZ</h3>
                        <span>Plumber</span>
                    </div>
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