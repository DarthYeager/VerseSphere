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
        header('Location: login.php');
        exit();
    }
    if (!isset($_GET['job_id']) || empty($_GET['job_id'])) {
        die("<p class='error'>Job ID missing in URL!</p>");
    }
    $job_id = $_GET['job_id'];
    $select_job = $conn->prepare("SELECT * FROM jobs WHERE job_id = :job_id");
    $select_job->bindParam(':job_id', $job_id, PDO::PARAM_INT);
    $select_job->execute();
    if ($select_job->rowCount() === 0) {
        die("<p class='empty'>No job found!</p>");
    }
    $fetch_job = $select_job->fetch(PDO::FETCH_ASSOC);
    $min_salary = $fetch_job['min_salary'];
    $max_salary = $fetch_job['max_salary'];
    $salary_range = formatSalary($min_salary) . "-" . formatSalary($max_salary);
    $update_counter = $conn->prepare("UPDATE jobs SET day_counter = DATEDIFF(CURDATE(), date)");
    $update_counter->execute();
    function formatSalary($salary){
        return ($salary >= 1000) ? round($salary / 1000) . 'k' : $salary;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <section class="job-details">
        <h1 class="heading">Job Details</h1>
        <div class="details">
            <div class="job-info">
                <h3><?php echo htmlspecialchars($fetch_job['profession']); ?></h3>
                <p><?php echo htmlspecialchars($fetch_job['platform']); ?></p>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($fetch_job['place']); ?></p>
            </div>
            <div class="basic-details">
                <h3>Salary</h3>
                <p><?php echo htmlspecialchars(formatSalary($fetch_job['min_salary'])) . "-" . htmlspecialchars(formatSalary($fetch_job['max_salary'])); ?></p>
                <h3>Benefits</h3>
                <p>Work from Home, Health Insurance</p>
                <h3>Job Type</h3>
                <p><?php echo htmlspecialchars($fetch_job['type']); ?></p>
                <h3>Schedule</h3>
                <p><?php echo htmlspecialchars($fetch_job['shift']); ?></p>
            </div>
            <ul>
                <h3>Requirements</h3>
                <li><?php echo htmlspecialchars($fetch_job['requirements']); ?></li>
            </ul>
            <ul>
                <h3>Qualifications</h3>
                <li><?php echo htmlspecialchars($fetch_job['qualifications']); ?></li>
            </ul>
            <ul>
                <h3>Skills</h3>
                <li><?php echo htmlspecialchars($fetch_job['skills']); ?></li>
            </ul>
            <div class="description">
                <h3>Job Description</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam sunt, veritatis eos distinctio in laudantium nostrum cum necessitatibus beatae vitae laboriosam maxime libero unde explicabo aliquid architecto eius provident ex accusantium dolor delectus eaque excepturi consequuntur! Dolorem deleniti, aut dolore beatae repellendus velit quae a, exercitationem, explicabo optio ratione suscipit.</p>
                <ul>
                    <li>Hiring <?php echo htmlspecialchars($fetch_job['vacancy']); ?> candidate for this role</li>
                    <li>Posted <?php echo htmlspecialchars($fetch_job['day_counter']); ?> days ago</li>
                </ul>
            </div>
            <form action="" method="post" class="flex-btn">
            <a href="apply_job.php?job_id=<?php echo $fetch_job['job_id']; ?>" class="btn">Apply Now</a>
            </form>
        </div>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>
</html>