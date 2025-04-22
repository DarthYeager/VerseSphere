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
   if (isset($_GET['category'])) {
      $category = $_GET['category'];
   }
   else {
      $category = '';
   }
   include 'components/like_post.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="posts-container">
      <h1 class="heading">Post Categories</h1>
      <div class="box-container">
         <?php
         $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE category = ? AND status = ?");
         $select_posts->execute([$category, 'active']);
         if ($select_posts->rowCount() > 0) {
            while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
               $post_id = $fetch_posts['post_id'];
               $author_name = 'Unknown';
               if (!empty($fetch_posts['user_id'])) {
                  $get_user = $conn->prepare("SELECT name FROM `users` WHERE user_id = ?");
                  $get_user->execute([$fetch_posts['user_id']]);
                  if ($get_user->rowCount() > 0) {
                     $author_data = $get_user->fetch(PDO::FETCH_ASSOC);
                     $author_name = $author_data['name'];
                  }
               }
               elseif (!empty($fetch_posts['admin_id'])) {
                  $get_admin = $conn->prepare("SELECT name FROM `admin` WHERE admin_id = ?");
                  $get_admin->execute([$fetch_posts['admin_id']]);
                  if ($get_admin->rowCount() > 0) {
                     $admin_data = $get_admin->fetch(PDO::FETCH_ASSOC);
                     $author_name = $admin_data['name'];
                  }
               }
               $count_post_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
               $count_post_comments->execute([$post_id]);
               $total_post_comments = $count_post_comments->rowCount();
               $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
               $count_post_likes->execute([$post_id]);
               $total_post_likes = $count_post_likes->rowCount();
               $confirm_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND post_id = ?");
               $confirm_likes->execute([$user_id, $post_id]);
         ?>
               <form class="box" method="post">
                  <input type="hidden" name="post_id" value="<?= $post_id; ?>">
                  <div class="post-admin">
                     <i class="fas fa-user"></i>
                     <div>
                        <a href="author_posts.php?author=<?= urlencode($author_name); ?>"><?= $author_name; ?></a>
                        <div><?= $fetch_posts['date']; ?></div>
                     </div>
                  </div>
                  <?php if ($fetch_posts['image'] != '') { ?>
                     <img src="uploaded_img/<?= $fetch_posts['image']; ?>" class="post-image" alt="">
                  <?php } ?>
                  <div class="post-title"><?= $fetch_posts['title']; ?></div>
                  <div class="post-content content-150"><?= $fetch_posts['content']; ?></div>
                  <a href="view_post.php?post_id=<?= $post_id; ?>" class="inline-btn">read more</a>
                  <div class="icons">
                     <a href="view_post.php?post_id=<?= $post_id; ?>"><i class="fas fa-comment"></i><span>(<?= $total_post_comments; ?>)</span></a>
                     <button type="submit" name="like_post">
                        <i class="fas fa-heart" style="<?= ($confirm_likes->rowCount() > 0) ? 'color:var(--red);' : ''; ?>"></i>
                        <span>(<?= $total_post_likes; ?>)</span>
                     </button>
                  </div>
               </form>
         <?php
            }
         }
         else {
            echo '<p class="empty">No Posts Found For This Category!</p>';
         }
         ?>
      </div>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="script.js"></script>
</body>
</html>
