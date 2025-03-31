<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
        <div class="message">
            <span>' . $message . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">
    <div class="header-1">
        <div class="flex">
            <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-x-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
            </div>
            <p>New <a href="../login.php">Login</a> | <a href="../register.php">Register</a></p>
        </div>
    </div>
    <div class="header-2">
        <div class="flex">
            <a href="home.php" class="logo">VerseSphere Store</a>
            <nav class="navbar">
                <a href="home.php">Home</a>
                <a href="about.php">About</a>
                <a href="shop.php">Shop</a>
                <a href="contact.php">Contact</a>
                <a href="orders.php">Orders</a>
            </nav>
            <div class="icons">
                <div id="menu-btn" class="fas fa-bars"></div>
                <a href="search_page.php" class="fas fa-search"></a>
                <div id="user-btn" class="fas fa-users"></div>
                <?php
                $stmt = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id = :user_id");
                $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                $stmt->execute();
                $cart_rows_number = $stmt->fetchColumn();
                ?>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_rows_number; ?>)</span></a>
            </div>
            <div class="user-box">
                <?php
                $select_profile = $conn->prepare("SELECT * FROM `users` WHERE user_id = ?");
                $select_profile->execute([$user_id]);
                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                ?>
                    <img src="../uploaded_files/user_images/<?= htmlspecialchars($fetch_profile['image']); ?>" alt="">
                    <p>Username: <span><?= htmlspecialchars($fetch_profile['name']); ?></span></p>
                    <p>Email: <span><?= htmlspecialchars($fetch_profile['email']); ?></span></p>
                    <a href="logout.php" class="delete-btn">Log Out</a>
                <?php
                } else {
                    header("Location: login.php");
                    exit();
                }
                ?>
            </div>
        </div>
    </div>
</header>