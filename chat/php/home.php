<?php 
    session_start();
    include '../../components/connect.php'; 
    if (!isset($_SESSION['user_id'])) {
        echo "User is not logged in.";
        exit();
    }
    $outgoing_chat_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE NOT user_id = :outgoing_chat_id ORDER BY user_id DESC";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $stmt->execute();
        $output = "";
        if ($stmt->rowCount() == 0) {
            $output .= "No users are available to chat";
        }
        else {
            include 'user_data.php';
        }
        echo $output;
    }
    catch (PDOException $e) {
        echo "Error executing query: " . $e->getMessage();
    }
?>
