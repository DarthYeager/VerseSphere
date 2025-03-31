<?php
session_start();
include '../components/connect.php';
if (isset($_SESSION['employee_id'])) {
    $employee_id = $_SESSION['employee_id'];
    try {
        $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
        $stmt->execute();
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($employee) {
            $name = $employee['name'];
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
    $employee_id = '';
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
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
    <?php include 'job_footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>