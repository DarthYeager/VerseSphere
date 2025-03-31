<?php 
    include '../../components/connect.php';
    session_start();
    if (!isset($_SESSION['admin_id'])) {
        header('location: admin_login.php');
        exit();
    }
    
    $admin_id = $_SESSION['admin_id'];
    $select = $conn->prepare("SELECT * FROM admin WHERE admin_id = :admin_id");
    $select->execute(['admin_id' => $admin_id]);
    if ($select->rowCount() > 0) {
        $row = $select->fetch(PDO::FETCH_ASSOC);
        if ($row['status'] !== 'Active Now') {
            $update_status = $conn->prepare("UPDATE admin SET status = 'Active Now' WHERE admin_id = :admin_id");
            $update_status->execute(['admin_id' => $admin_id]);
        }
    }
    else {
        header('location: admin_login.php');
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
        <section class="admins">
            <header class="profile">
                <div class="content">
                <a href="update_profile.php">
                    <img src="../../uploaded_files/admin_images/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?: '../admin_chat/uploaded_img/default-avatar.png'; ?>" alt="Admin Profile">
                </a>
                    <div class="details">
                        <span><?php echo htmlspecialchars($row['name']); ?></span>
                        <p><?php echo htmlspecialchars($row['status']); ?></p>
                    </div>
                </div>
                <a href="php/logout.php" class="logout">Log Out</a>
            </header>
            <form action="" method="post" class="search">
                <input type="text" name="search_box" placeholder="Enter Name to Search">
                <button name="search_admin"><img src="images/search.svg" alt=""></button>
            </form>
            <div class="all_admins">
            </div>
        </section>
    </div>
    <script src="js/home.js"></script>
</body>
</html>