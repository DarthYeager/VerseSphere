<?php 
    include '../../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: ../login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $logout_id = $conn->quote($_GET['logout_id']);
    if (!isset($_GET['logout_id'])) {
        header('location: home.php');
        exit();
    }
    else {
        $status = "Offline Now";
        $sql = "UPDATE users SET status = :status WHERE user_id = :logout_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':logout_id', $logout_id, PDO::PARAM_STR);
        if ($stmt->execute()) {
            session_unset();
            session_destroy();
            header('location: ../login.php');
            exit();
        }
        else {
            echo "Error: Unable to update status.";
        }
    }
?>