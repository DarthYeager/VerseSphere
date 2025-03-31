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
    <title>View Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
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
                    <a href="view_jobs.php" class="btn">View Details</a>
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
                    <a href="view_jobs.php" class="btn">View Details</a>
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
                    <a href="view_jobs.php" class="btn">View Details</a>
                    <button type="submit" class="fas fa-heart" name="save"></button>
                </div>
            </div>
        </div>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>