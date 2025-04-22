<?php
   include '../components/connect.php';
   session_start();
   if (isset($_SESSION['user_id'])) {
      $user_id = $_SESSION['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
   include 'components/like_post.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Authors</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="authors">
      <h1 class="heading">Authors</h1>
      <div class="box-container">
         <?php
         $select_admins = $conn->prepare("SELECT * FROM `admin`");
         $select_admins->execute();
         if ($select_admins->rowCount() > 0) {
            while ($admin = $select_admins->fetch(PDO::FETCH_ASSOC)) {
               $admin_id = $admin['admin_id'];
               $count_admin_posts = $conn->prepare("SELECT * FROM `posts` WHERE admin_id = ? AND status = ?");
               $count_admin_posts->execute([$admin_id, 'active']);
               $total_admin_posts = $count_admin_posts->rowCount();
               $count_admin_likes = $conn->prepare("SELECT * FROM `likes` WHERE admin_id = ?");
               $count_admin_likes->execute([$admin_id]);
               $total_admin_likes = $count_admin_likes->rowCount();
               $count_admin_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
               $count_admin_comments->execute([$admin_id]);
               $total_admin_comments = $count_admin_comments->rowCount();
         ?>
               <div class="box">
                  <p>Author : <span><?= $admin['name']; ?> (Admin)</span></p>
                  <p>Total Posts : <span><?= $total_admin_posts; ?></span></p>
                  <p>Posts Likes : <span><?= $total_admin_likes; ?></span></p>
                  <p>Posts Comments : <span><?= $total_admin_comments; ?></span></p>
                  <a href="author_posts.php?author=<?= urlencode($admin['name']); ?>" class="btn">View Posts</a>
               </div>
         <?php
            }
         }
         ?>
         <?php
         $select_users = $conn->prepare("SELECT * FROM `users`");
         $select_users->execute();
         if ($select_users->rowCount() > 0) {
            while ($user = $select_users->fetch(PDO::FETCH_ASSOC)) {
               $user_id = $user['user_id'];
               $count_user_posts = $conn->prepare("SELECT * FROM `posts` WHERE user_id = ? AND status = ?");
               $count_user_posts->execute([$user_id, 'active']);
               $total_user_posts = $count_user_posts->rowCount();
               $count_user_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ?");
               $count_user_likes->execute([$user_id]);
               $total_user_likes = $count_user_likes->rowCount();
               $count_user_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ?");
               $count_user_comments->execute([$user_id]);
               $total_user_comments = $count_user_comments->rowCount();
         ?>
               <div class="box">
                  <p>Author : <span><?= $user['name']; ?></span></p>
                  <p>Total Posts : <span><?= $total_user_posts; ?></span></p>
                  <p>Posts Likes : <span><?= $total_user_likes; ?></span></p>
                  <p>Posts Comments : <span><?= $total_user_comments; ?></span></p>
                  <a href="author_posts.php?author=<?= urlencode($user['name']); ?>" class="btn">View Posts</a>
               </div>
         <?php
            }
         }
         if ($select_admins->rowCount() == 0 && $select_users->rowCount() == 0) {
            echo '<p class="empty">No Authors Found</p>';
         }
         ?>
      </div>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="script.js"></script>
</body>
</html>