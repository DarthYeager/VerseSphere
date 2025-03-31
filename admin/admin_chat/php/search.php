<?php 
    include '../../../components/connect.php';
    session_start();
    $outgoing_chat_id = $_SESSION['admin_id'];
    $searchOn = $_POST['searchOn'];
    try {
        $sql = "SELECT * FROM admin WHERE NOT admin_id = :outgoing_chat_id
                AND (name LIKE :searchOn)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $searchLike = "%{$searchOn}%";
        $stmt->bindParam(':searchOn', $searchLike, PDO::PARAM_STR);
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
        echo "Error: " . $e->getMessage();
    }
?>