<?php
   include '../components/connect.php';
   session_start();
   $admin_id = $_SESSION['admin_id'];
   if (!isset($admin_id)) {
      header('location:admin_login.php');
   }
   $update_counter = $conn->prepare("UPDATE jobs SET day_counter = DATEDIFF(CURDATE(), date)");
   $update_counter->execute();
?>

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include '../components/admin_header.php' ?>
   <section class="dashboard">
      <h1 class="heading">Dashboard</h1>
      <div class="box-container">
         <div class="box">
            <h3>Welcome!</h3>
            <?php
               $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE admin_id = ?");
               $select_profile->execute([$admin_id]);
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
            <p><?= $fetch_profile ? htmlspecialchars($fetch_profile['name']) : 'Admin'; ?></p>
            <a href="update_profile.php" class="btn">Update Profile</a>
         </div>
         <div class="box">
            <?php
            $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ?");
            $select_posts->execute([$admin_id]);
            $numbers_of_posts = $select_posts->rowCount();
            ?>
            <h3><?= $numbers_of_posts; ?></h3>
            <p>Posts Added</p>
            <a href="add_posts.php" class="btn">Add new post</a>
         </div>
         <div class="box">
            <?php
            $select_active_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
            $select_active_posts->execute([$admin_id, 'active']);
            $numbers_of_active_posts = $select_active_posts->rowCount();
            ?>
            <h3><?= $numbers_of_active_posts; ?></h3>
            <p>Active Posts</p>
            <a href="view_posts.php" class="btn">See Posts</a>
         </div>
         <div class="box">
            <?php
            $select_deactive_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
            $select_deactive_posts->execute([$admin_id, 'deactive']);
            $numbers_of_deactive_posts = $select_deactive_posts->rowCount();
            ?>
            <h3><?= $numbers_of_deactive_posts; ?></h3>
            <p>Deactive Posts</p>
            <a href="view_posts.php" class="btn">See Posts</a>
         </div>
         <div class="box">
            <?php
            $select_users = $conn->prepare("SELECT * FROM `users`");
            $select_users->execute();
            $numbers_of_users = $select_users->rowCount();
            ?>
            <h3><?= $numbers_of_users; ?></h3>
            <p>Users Account</p>
            <a href="users_accounts.php" class="btn">See Users</a>
         </div>
         <div class="box">
            <?php
            $select_admins = $conn->prepare("SELECT * FROM `admin`");
            $select_admins->execute();
            $numbers_of_admins = $select_admins->rowCount();
            ?>
            <h3><?= $numbers_of_admins; ?></h3>
            <p>Admins Account</p>
            <a href="admin_accounts.php" class="btn">See Admins</a>
         </div>
         <div class="box">
            <?php
            $select_employees = $conn->prepare("SELECT * FROM `employees`");
            $select_employees->execute();
            $numbers_of_employees = $select_employees->rowCount();
            ?>
            <h3><?= $numbers_of_employees; ?></h3>
            <p>Employees Account</p>
            <a href="employee_accounts.php" class="btn">See Employees</a>
         </div>
         <div class="box">
            <?php
            $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
            $select_comments->execute([$admin_id]);
            $select_comments->execute();
            $numbers_of_comments = $select_comments->rowCount();
            ?>
            <h3><?= $numbers_of_comments; ?></h3>
            <p>Comments added</p>
            <a href="comments.php" class="btn">See Comments</a>
         </div>
         <div class="box">
            <?php
            $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE admin_id = ?");
            $select_likes->execute([$admin_id]);
            $select_likes->execute();
            $numbers_of_likes = $select_likes->rowCount();
            ?>
            <h3><?= $numbers_of_likes; ?></h3>
            <p>Total Likes</p>
            <a href="view_posts.php" class="btn">See Posts</a>
         </div>
      </div>
   </section>
   <script src="admin_script.js"></script>
</body>

</html>