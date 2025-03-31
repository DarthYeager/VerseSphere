<?php 
    session_start();
    include '../../../components/connect.php';
    if (!isset($_SESSION['admin_id'])) {
        echo "Admin is not logged in.";
        exit();
    }
    $outgoing_chat_id = $_SESSION['admin_id'];
    $sql = "SELECT * FROM admin WHERE NOT admin_id = :outgoing_chat_id ORDER BY admin_id DESC";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $stmt->execute();
        $output = "";
        if ($stmt->rowCount() == 0) {
            $output .= "No admins are available to chat";
        }
        else {
            include 'admin_data.php';
        }
        echo $output;
    }
    catch (PDOException $e) {
        echo "Error executing query: " . $e->getMessage();
    }
?>