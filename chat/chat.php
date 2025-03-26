<?php 
    @include '../components/connect.php';
    session_start();
    $user_id = $_SESSION['user_id'] ?? null;
    $get_user_id = $_GET['user_id'] ?? null;
    if (!$user_id) {
        header('location: login.php');
        exit;
    }
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $get_user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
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
                <a href="home.php" class="back-icon"><img src="images/arrow.svg" alt=""></a>
                <img src="uploaded_img/<?php echo htmlspecialchars($row['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" alt="">
                <div class="details">
                    <span><?php echo htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <p><?php echo htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </header>
            <div class="chat-box">
            </div>
            <form action="" class="typing-area" method="POST">
                <input type="text" name="incoming_chat_id" value="<?php echo htmlspecialchars($get_user_id ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="incoming_chat_id" hidden>
                <input type="text" name="chat" class="input-field" placeholder="Type a message here....">
                <button class="image"><img src="images/camera.svg" alt=""></button>
                <input type="file" name="send_image" accept="image/*" class="upload_img" hidden>
                <button class="send_btn" name="send_btn"><img src="../chat/images/send.svg" alt=""></button>
            </form>
        </section>
    </div>
    <script src="../chat/js/chat.js"></script>
</body>
</html>