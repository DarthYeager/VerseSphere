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
            $name = $employee ? $employee['name'] : '';
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        header('Location: login.php');
        exit();
    }
    $update_counter = $conn->prepare("UPDATE jobs SET day_counter = DATEDIFF(CURDATE(), date)");
    $update_counter->execute();
    function formatSalary($salary) {
        return ($salary >= 1000) ? round($salary / 1000) . 'k' : $salary;
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Jobs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <section class="job-filter">
        <h1 class="heading">Filter Jobs</h1>
        <form id="jobFilterForm">
            <div class="flex">
                <div class="box">
                    <p>Job Title</p>
                    <input type="text" id="jobTitle" placeholder="keyword, category or platform" maxlength="20" class="input">
                </div>
                <div class="box">
                    <p>Job Location</p>
                    <input type="text" id="jobLocation" placeholder="place" maxlength="50" class="input">
                </div>
            </div>
            <div class="dropdown-container">
                <div class="dropdown">
                    <input type="text" id="datePosted" readonly placeholder="date posted" maxlength="20" class="output">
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
                    <input type="text" id="salary" readonly placeholder="Estimated Salary" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">1k or less</p>
                        <p class="items">1k - 5k</p>
                        <p class="items">5k - 10k</p>
                        <p class="items">10k - 20k</p>
                        <p class="items">20k - 30k</p>
                        <p class="items">30k - 40k</p>
                        <p class="items">40k - 50k</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" id="jobType" readonly placeholder="Job Type" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">Full-Time</p>
                        <p class="items">Part-Time</p>
                        <p class="items">Internship</p>
                        <p class="items">Contract</p>
                        <p class="items">Temporary</p>
                        <p class="items">Fresher</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" id="educationLevel" readonly placeholder="Education Level" maxlength="20" class="output">
                    <div class="lists">
                        <p class="items">10th pass</p>
                        <p class="items">12th pass</p>
                        <p class="items">Bachelor's Degree</p>
                        <p class="items">Master's Degree</p>
                        <p class="items">Diploma</p>
                    </div>
                </div>
                <div class="dropdown">
                    <input type="text" id="workShifts" readonly placeholder="Work Shifts" maxlength="20" class="output">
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
            <?php
            try {
                $select_jobs = $conn->query("SELECT * FROM `jobs`");
                if ($select_jobs->rowCount() > 0) {
                    while ($fetch_jobs = $select_jobs->fetch(PDO::FETCH_ASSOC)) {
                        $min_salary = $fetch_jobs['min_salary'];
                        $max_salary = $fetch_jobs['max_salary'];
                        $salary_range = formatSalary($min_salary) . "-" . formatSalary($max_salary);
            ?>
                        <div class="box">
                            <div class="company">
                                <div>
                                    <h3><?php echo htmlspecialchars($fetch_jobs['platform']); ?></h3>
                                    <p><?php echo htmlspecialchars($fetch_jobs['day_counter']); ?> Days Ago</p>
                                </div>
                            </div>
                            <h3 class="job-title"><?php echo htmlspecialchars($fetch_jobs['profession']); ?></h3>
                            <p class="location"><i class="fas fa-map-marker-alt"></i> <span></span><?php echo htmlspecialchars($fetch_jobs['place']); ?></p>
                            <div class="tags">
                                <p><i class="fas fa-indian-rupee-sign"></i><span><?php echo htmlspecialchars(formatSalary($fetch_jobs['min_salary'])) . "-" . htmlspecialchars(formatSalary($fetch_jobs['max_salary'])); ?></span></p>
                                <p><i class="fas fa-briefcase"></i> <span><?php echo htmlspecialchars($fetch_jobs['type']); ?></span></p>
                                <p><i class="fas fa-clock"></i> <span><?php echo htmlspecialchars($fetch_jobs['shift']); ?></span></p>
                            </div>
                            <div class="flex-btn">
                                <a href="view_jobs.php?job_id=<?php echo $fetch_jobs['job_id']; ?>" class="btn">View Details</a>
                                <button type="submit" class="fas fa-heart" name="save"></button>
                            </div>
                        </div>
            <?php
                    }
                } else {
                    echo '<p class="empty">No Jobs Added Yet!</p>';
                }
            } catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
            ?>
        </div>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>
</html>