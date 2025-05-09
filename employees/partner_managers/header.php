<?php
if (isset($message) && is_array($message)) {
    foreach ($message as $msg) {
        echo '
        <div class="message">
            <span>' . htmlspecialchars($msg) . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">
    <div class="flex">
        <a href="dashboard.php" class="logo">Partner<span>Managers</span></a>
        <nav class="navbar">
            <a href="dashboard.php">Home</a>
            <a href="products.php">Products</a>
            <a href="admin_users.php">Users</a>
            <a href="contacts.php">Messages</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
        </div>
        <div class="account-box">
            <img src="../../uploaded_files/employee_images/<?php echo htmlspecialchars($image); ?>" alt="">
            <p>Name: <span><?php echo htmlspecialchars($name); ?></span></p>
            <p>Email: <span><?php echo htmlspecialchars($email); ?></span></p>
            <a href="update.php" class="btn" style="margin-bottom: 8px; display: inline-block;">Update Profile</a>
            <a href="../../job/logout.php" class="delete-btn">Log Out</a>
        </div>
    </div>
</header>