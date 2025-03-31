<?php 
    include '../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: ../login.php');
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $select = $conn->prepare("SELECT * FROM users WHERE user_id = :user_id");
    $select->execute(['user_id' => $user_id]);
    
    if ($select->rowCount() > 0) {
        $row = $select->fetch(PDO::FETCH_ASSOC);
        if ($row['status'] !== 'Active Now') {
            $update_status = $conn->prepare("UPDATE users SET status = 'Active Now' WHERE user_id = :user_id");
            $update_status->execute(['user_id' => $user_id]);
        }
    }
    else {
        header('location: ../login.php');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Home page</title>
</head>
<body>
    <div class="container">
        <section class="users">
            <header class="profile">
                <div class="content">
                <a href="update_profile.php">
                    <img src="../uploaded_files/user_images/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?: '../chat/uploaded_img/default-avatar.png'; ?>" alt="User Profile">
                </a>
                    <div class="details">
                        <span><?php echo htmlspecialchars($row['name']); ?></span>
                        <p><?php echo htmlspecialchars($row['status']); ?></p>
                    </div>
                </div>
                <a href="php/logout.php" class="logout">Log Out</a>
            </header>
            <form action="" method="post" class="search">
                <input type="text" name="search_box" placeholder="Enter Name or Email to Search">
                <button name="search_user"><img src="images/search.svg" alt=""></button>
            </form>
            <div class="all_users">
            </div>
        </section>
    </div>
    <script src="js/home.js"></script>
</body>
</html>