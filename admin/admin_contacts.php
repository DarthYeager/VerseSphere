<?php
    include '../components/connect.php';
    session_start();
    $admin_id = $_SESSION['admin_id'] ?? null;
    if (!$admin_id) {
        header('location:admin_login.php');
        exit;
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $stmt = $conn->prepare("DELETE FROM `contact` WHERE msg_id = :delete_id");
        $stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();
        header('location:admin_contacts.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <?php include '../components/admin_header.php'; ?>
    <section class="messages">
        <h1 class="heading">Messages</h1>
        <div class="box-container">
            <?php
                $stmt = $conn->prepare("SELECT * FROM `contact` WHERE platform = :platform");
                $platform = 'Home Page';
                $stmt->bindParam(':platform', $platform, PDO::PARAM_STR);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    while ($fetch_contact = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="box">
                <p>Name: <span><?php echo htmlspecialchars($fetch_contact['name']); ?></span></p>
                <p>Number: <span><?php echo htmlspecialchars($fetch_contact['number']); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($fetch_contact['email']); ?></span></p>
                <p>Message: <span><?php echo htmlspecialchars($fetch_contact['message']); ?></span></p>
                <a href="admin_contacts.php?delete=<?php echo $fetch_contact['msg_id']; ?>" onclick="return confirm('Delete this message?');" class="delete-btn">Delete Message</a>
            </div>
            <?php
                    }
                } else {
                    echo '<p class="empty">You Have No Messages!</p>';
                }
            ?>
        </div>
    </section>
    <script src="admin_script.js"></script>
</body>
</html>