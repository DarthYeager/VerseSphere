<?php 
    include '../../components/connect.php';
    session_start();
    $outgoing_chat_id = $_SESSION['user_id'];
    $searchOn = $_POST['searchOn'];
    try {
        $sql = "SELECT * FROM users WHERE NOT user_id = :outgoing_chat_id
                AND (name LIKE :searchOn OR email LIKE :searchOn)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $searchLike = "%{$searchOn}%";
        $stmt->bindParam(':searchOn', $searchLike, PDO::PARAM_STR);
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
        echo "Error: " . $e->getMessage();
    }
?>