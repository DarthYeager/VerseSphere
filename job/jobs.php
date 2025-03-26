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
    <title>All Jobs</title>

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
    <section class="job-filter">
        <h1 class="heading">Filter Jobs</h1>
        <form action="" method="post">
            <div class="flex">
                <div class="box">
                    <p>Job Title<span>*</span></p>
                    <input type="text" name="title" placeholder="keyword, category or company" required maxlength="20" class="input">
                </div>
                <div class="box">
                    <p>Job Location</p>
                <input type="text" name="location" placeholder="city, state or country" required maxlength="50" class="input">
                </div>
            </div>
            <div class="dropdown-container">
                <div class="dropdown">
                    <input type="text" readonly placeholder="date posted" name="Date" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">Today</p>
                        <p class="items">3 days ago</p>
                        <p class="items">7 days ago</p>
                        <p class="items">10 days ago</p>
                        <p class="items">15 days ago</p>
                        <p class="items">30 days ago</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" readonly name="date" placeholder="Estimated Salary" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">1k or less</p>
                        <p class="items">1k - 5k</p>
                        <p class="items">5k - 10k</p>
                        <p class="items">10k - 20k</p>
                        <p class="items">20k - 30k</p>
                        <p class="items">30k - 40k</p>
                        <p class="items">40k - 50k</p>
                        <p class="items">50k - 1 lakh</p>
                        <p class="items">1 lakh - 5 lakh</p>
                        <p class="items">5 lakh - 10 lakh</p>
                        <p class="items">10 lakh - 20 lakh</p>
                        <p class="items">20 lakh - 50 lakh</p>
                        <p class="items">50 lakh - 1 crore</p>
                        <p class="items">1 crore - 5 crore</p>
                        <p class="items">5 crore - 10 crore</p>
                        <p class="items">10 crore or more</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" readonly name="date" placeholder="Job Type" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">Full-Time</p>
                        <p class="items">Part-Time</p>
                        <p class="items">Internship</p>
                        <p class="items">Contract</p>
                        <p class="items">Temparary</p>
                        <p class="items">Fresher</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" readonly name="date" placeholder="Education Level" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">10th pass</p>
                        <p class="items">12th pass</p>
                        <p class="items">Bachlelor's Degree</p>
                        <p class="items">Master's Degree</p>
                        <p class="items">Diploma</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" readonly name="date" placeholder="Work Shifts" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">Day Shift</p>
                        <p class="items">Night Shift</p>
                        <p class="items">Flexible Shift</p>
                        <p class="items">Fixed Shift</p>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <section class="jobs-container">
        <h1 class="heading">All Jobs</h1>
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
    <script>
        let dropdown_items = document.querySelectorAll('.job-filter form .dropdown-container .dropdown .lists .items');
        dropdown_items.forEach(items =>{
            items.onclick = () =>{
                items_parent = items.parentElement.parentElement;
                let output = items_parent.querySelector('.output');
                output.value = items.innerText;
            }
        });
    </script>
</body>
</html>