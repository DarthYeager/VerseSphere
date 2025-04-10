<?php 
    include '../components/connect.php';
    session_start();
    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];
        try {
            $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            $name = $employee ? $employee['name'] : '';
            $email = $employee ? $employee['email'] : '';
            $image = $employee ? $employee['image'] : '';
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
    $message = [];
    $search_results = [];
    if (isset($_POST['search'])) {
        $title = trim($_POST['title']);
        $location = trim($_POST['location']);
        try {
            $query = "SELECT * FROM `jobs` WHERE 1";
            $params = [];
            if (!empty($title)) {
                $query .= " AND profession LIKE :title";
                $params[':title'] = "%$title%";
            }
            if (!empty($location)) {
                $query .= " AND place LIKE :location";
                $params[':location'] = "%$location%";
            }
            $stmt = $conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }
            $stmt->execute();
            $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (empty($search_results)) {
                $message[] = "Search Result not found";
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <div class="home-container">
        <section class="home">
            <form action="" method="post" id="jobFilterForm">
                <h3>Find Your Next Job</h3>
                <p>Job Title<span>*</span></p>
                <input type="text" name="title" placeholder="keyword, category or platform" maxlength="20" class="input">
                <p>Job Location</p>
                <input type="text" name="location" placeholder="place" maxlength="50" class="input">
                <input type="submit" value="search job" name="search" class="btn">
            </form>
            <?php if (!empty($message) && is_array($message)) {
                foreach ($message as $msg) {
                    echo "<div class='message'>$msg</div>";
                }
            } ?>
        </section>
    </div>
    
    <section class="category">
        <h1 class="heading">Job Categories</h1>
        <div class="box-container">
            <?php
            try {
                $select_profession = $conn->query("SELECT profession, vacancy FROM `jobs` GROUP BY profession");
                if ($select_profession->rowCount() > 0) {
                    while ($fetch_profession = $select_profession->fetch(PDO::FETCH_ASSOC)) {
            ?>
                        <a href="jobs.php?profession=<?php echo urlencode($fetch_profession['profession']); ?>" class="box">
                            <i class="fas fa-briefcase"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($fetch_profession['profession']); ?></h3>
                                <span><?php echo htmlspecialchars($fetch_profession['vacancy']); ?> Jobs</span>
                            </div>
                        </a>
            <?php
                    }
                } else {
                    echo '<p class="empty">No Job Categories Found!</p>';
                }
            } catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
            ?>
        </div>
    </section>
    
    <section class="jobs-container">
        <h1 class="heading">Latest Jobs</h1>
        <div class="box-container">
            <?php
            try {
                $select_jobs = $conn->query("SELECT * FROM `jobs` LIMIT 6");
                if ($select_jobs->rowCount() > 0) {
                    while ($fetch_jobs = $select_jobs->fetch(PDO::FETCH_ASSOC)) {
            ?>
                        <div class="box">
                            <div class="company">
                                <div>
                                    <h3><?php echo htmlspecialchars($fetch_jobs['platform']); ?></h3>
                                    <p><?php echo htmlspecialchars($fetch_jobs['day_counter']); ?> Days Ago</p>
                                </div>
                            </div>
                            <h3 class="job-title"><?php echo htmlspecialchars($fetch_jobs['profession']); ?></h3>
                            <p class="location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($fetch_jobs['place']); ?></p>
                            <div class="tags">
                            <p><i class="fas fa-indian-rupee-sign"></i><span><?php echo htmlspecialchars(formatSalary($fetch_jobs['min_salary'])) . "-" . htmlspecialchars(formatSalary($fetch_jobs['max_salary'])); ?></span></p>
                                <p><i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($fetch_jobs['type']); ?></p>
                                <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($fetch_jobs['shift']); ?></p>
                            </div>
                            <div class="flex-btn">
                                <a href="view_jobs.php?job_id=<?php echo $fetch_jobs['job_id']; ?>" class="btn">View Details</a>
                                <button type="submit" class="fas fa-heart" name="save"></button>
                            </div>
                        </div>
            <?php
                    }
                }
                else {
                    echo '<p class="empty">No Jobs Added Yet!</p>';
                }
            } catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
            ?>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="jobs.php" class="btn">View All</a>
        </div>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>
</html>