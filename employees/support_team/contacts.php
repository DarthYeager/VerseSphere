<?php
    include '../../components/connect.php';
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
        header('Location: location:../../job/login.php');
        exit();
    }
    if (isset($_GET['delete'])) {
        $delete_id = (int) $_GET['delete'];
        try {
            $delete_stmt = $conn->prepare("DELETE FROM `contact` WHERE contact_id = ?");
            $delete_stmt->execute([$delete_id]);
            header('location:contacts.php');
            exit();
        } catch (PDOException $e) {
            die("Query Failed: " . $e->getMessage());
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="messages">
        <h1 class="title">Messages</h1>
        <div class="box-container">
            <?php
            try {
                $select_message = $conn->query("SELECT * FROM `contact`");
                if ($select_message->rowCount() > 0) {
                    while ($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="box">
                <p>Name: <span><?php echo htmlspecialchars($fetch_message['name']); ?></span></p>
                <p>Number: <span><?php echo htmlspecialchars($fetch_message['number']); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($fetch_message['email']); ?></span></p>
                <p>Message: <span><?php echo nl2br(htmlspecialchars($fetch_message['message'])); ?></span></p>
                <a href="admin_contacts.php?delete=<?php echo $fetch_message['msg_id']; ?>" 
                   onclick="return confirm('Delete this message?');" 
                   class="delete-btn">
                   Delete Message
                </a>
            </div>
            <?php
                    }
                } else {
                    echo '<p class="empty">You have No Messages!</p>';
                }
            } catch (PDOException $e) {
                echo "<p class='error'>Error fetching messages: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>