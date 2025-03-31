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
    <section class="flex">
        <div id="menu-btn" class="fas fa-bars-staggered"></div>
        <a href="index.html" class="logo"><i class="fas fa-briefcase"></i>VerseSphere Careers</a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="jobs.php">All Jobs</a>
            <a href="contact.php">Contact Us</a>
            <a href="login.php">Account</a>
        </nav>
        <?php if (!empty($employee_id)): ?>
            <a href="identity.php" class="btn" style="margin-top: 0;">Profile</a>
        <?php else: ?>
            <a href="identity.php" class="btn" style="margin-top: 0;">Your Application</a>
        <?php endif; ?>
    </section>
    <div class="employee-box">
        <?php if (!empty($employee_id)): ?>
            <p>Username: <span><?php echo htmlspecialchars($name); ?></span></p>
            <p>Email: <span><?php echo htmlspecialchars($email); ?></span></p>
            <a href="logout.php" class="btn">Your Application</a>
            <a href="logout.php" class="delete-btn">Log Out</a>
        <?php else: ?>
            <p>Username: <span>Guest</span></p>
            <p>Email: <span>N/A</span></p>
            <a href="login.php" class="btn">Login</a>
        <?php endif; ?>
    </div>
</header>