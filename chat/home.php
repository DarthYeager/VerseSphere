<?php 
    @include '../components/connect.php';
    session_start();
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        header('location: login.php');
        exit;
    }
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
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
    <title>Home Page</title>
</head>
<body>
    <div class="container">
        <section class="users">
            <header class="profile">
                <div class="content">
                    <a href="update_profile.php">
                        <img src="../uploaded_files/<?php echo htmlspecialchars($row['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" alt="">
                    </a>
                    <div class="details">
                        <span><?php echo htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                        <p><?php echo htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <a href="php/logout.php?logout_id=<?php echo htmlspecialchars($user_id, ENT_QUOTES, 'UTF-8'); ?>" class="logout">Logout</a>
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