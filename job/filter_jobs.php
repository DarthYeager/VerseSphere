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
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        header('Location: login.php');
        exit();
    }
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $salary = isset($_POST['salary']) ? trim($_POST['salary']) : '';
    $jobType = isset($_POST['jobType']) ? trim($_POST['jobType']) : '';
    $education = isset($_POST['education']) ? trim($_POST['education']) : '';
    $shift = isset($_POST['shift']) ? trim($_POST['shift']) : '';
    $query = "SELECT * FROM `jobs` WHERE 1";
    if (!empty($title)) {
        $query .= " AND (profession LIKE :title OR platform LIKE :title)";
    }
    if (!empty($location)) {
        $query .= " AND place LIKE :location";
    }
    if (!empty($date)) {
        $query .= " AND day_counter = :date";
    }
    if (!empty($salary)) {
        $query .= " AND salary = :salary";
    }
    if (!empty($jobType)) {
        $query .= " AND type = :jobType";
    }
    if (!empty($education)) {
        $query .= " AND qualification = :education";
    }
    if (!empty($shift)) {
        $query .= " AND shift = :shift";
    }
    $stmt = $conn->prepare($query);
    if (!empty($title)) $stmt->bindValue(':title', "%$title%", PDO::PARAM_STR);
    if (!empty($location)) $stmt->bindValue(':location', "%$location%", PDO::PARAM_STR);
    if (!empty($date)) $stmt->bindValue(':date', $date, PDO::PARAM_STR);
    if (!empty($salary)) $stmt->bindValue(':salary', $salary, PDO::PARAM_STR);
    if (!empty($jobType)) $stmt->bindValue(':jobType', $jobType, PDO::PARAM_STR);
    if (!empty($education)) $stmt->bindValue(':education', $education, PDO::PARAM_STR);
    if (!empty($shift)) $stmt->bindValue(':shift', $shift, PDO::PARAM_STR);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        while ($job = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $min_salary = $job['min_salary'];
            $max_salary = $job['max_salary'];
            $min_salary_formatted = formatSalary($min_salary);
            $max_salary_formatted = formatSalary($max_salary);
            echo "<div class='box'>
                    <h3>{$job['profession']}</h3>
                    <p>{$job['platform']}</p>
                    <p>{$job['place']}</p>
                    <p>{$min_salary_formatted}-{$max_salary_formatted}</p>
                    <p>{$job['type']}</p>
                    <p>{$job['shift']}</p>
                    <a href='view_jobs.php' class='btn'>View Details</a>
                </div>";
        }
    }
    else {
        echo "<p class='empty'>Can't find such job!</p>";
    }
    $update_counter = $conn->prepare("UPDATE jobs SET day_counter = DATEDIFF(CURDATE(), date)");
    $update_counter->execute();
    function formatSalary($salary) {
        if ($salary >= 1000) {
            $salary = round($salary / 1000);
            return $salary . 'k';
        }
        else {
            return $salary;
        }
    }
?>