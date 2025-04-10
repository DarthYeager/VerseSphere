<?php
    session_start();
    include '../components/connect.php';
    if (!isset($_SESSION['admin_id'])) {
        header('location:admin_login.php');
        exit;
    }
    $application_id = $_GET['application_id'] ?? null;
    $employee_id = $_GET['employee_id'] ?? null;
    $profession = $_GET['profession'] ?? null;
    if (!$application_id || !$employee_id || !$profession) {
        die("Invalid request.");
    }
    try {
        $updateVacancy = $conn->prepare("UPDATE jobs SET vacancy = vacancy - 1 WHERE profession = :profession AND vacancy > 0");
        $updateVacancy->bindParam(':profession', $profession);
        $updateVacancy->execute();
        if ($updateVacancy->rowCount() === 0) {
            die("No available vacancy for this profession.");
        }
        $updateEmployee = $conn->prepare("UPDATE employees SET profession = :profession WHERE employee_id = :employee_id");
        $updateEmployee->bindParam(':profession', $profession);
        $updateEmployee->bindParam(':employee_id', $employee_id);
        $updateEmployee->execute();
        $deleteApp = $conn->prepare("DELETE FROM applications WHERE application_id = :application_id");
        $deleteApp->bindParam(':application_id', $application_id);
        $deleteApp->execute();
        header('Location: applications.php?message=Application+Accepted');
        exit;
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
?>
