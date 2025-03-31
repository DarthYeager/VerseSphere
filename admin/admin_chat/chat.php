<?php 
    include '../../components/connect.php';
    session_start();
    $admin_id = $_SESSION['admin_id'] ?? null;
    $get_admin_id = $_GET['admin_id'] ?? null;
    if (!$admin_id || !$get_admin_id) {
        header('location: admin_login.php');
        exit;
    }
    try {
        $stmt = $conn->prepare("SELECT name, image, status FROM admin WHERE admin_id = :admin_id");
        $stmt->execute(['admin_id' => $get_admin_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            header('location: admin_login.php');
            exit;
        }
        $chat_admin_name = $row['name'] ?? 'Unknown Admin';
        $chat_admin_status = $row['status'] ?? 'Offline';
        $chat_admin_image = !empty($row['image']) ? '../../uploaded_files/admin_images/' . htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') : 'uploaded_img/default-avatar.png';
    }
    catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Chat Area</title>
</head>
<body>
    <div class="container">
        <section class="chat-area">
            <header>
                <a href="home.php" class="back-icon"><img src="images/arrow.svg" alt="Back"></a>
                <img src="../<?php echo $chat_admin_image; ?>" alt="Admin Profile">
                <div class="details">
                    <span><?php echo htmlspecialchars($chat_admin_name, ENT_QUOTES, 'UTF-8'); ?></span>
                    <p><?php echo htmlspecialchars($chat_admin_status, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </header>
            <div class="chat-box">
            </div>
            <form action="" class="typing-area" method="POST">
                <input type="hidden" name="incoming_chat_id" value="<?php echo htmlspecialchars($get_admin_id, ENT_QUOTES, 'UTF-8'); ?>" class="incoming_chat_id">
                <input type="text" name="chat" class="input-field" placeholder="Type a message here....">
                <button type="button" class="image"><img src="images/camera.svg" alt="Upload Image"></button>
                <input type="file" name="send_image" accept="image/*" class="upload_img" hidden>
                <button type="submit" class="send_btn" name="send_btn"><img src="../admin_chat/images/send.svg" alt="Send"></button>
            </form>
        </section>
    </div>
    <script src="../admin_chat/js/chat.js"></script>
</body>
</html>