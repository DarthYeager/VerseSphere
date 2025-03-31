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
    <title>View Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <section class="job-details">
        <h1 class="heading">Job Details</h1>
        <div class="details">
            <div class="job-info">
                <h3>Senior Web Designer</h3>
                <a href="view_company.php">IT Infosys Co.</a>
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
    <?php include 'job_footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>