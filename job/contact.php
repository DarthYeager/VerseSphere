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
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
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
    <?php include 'job_footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>