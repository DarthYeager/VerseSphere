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
   <title>Liked Posts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'components/user_header.php'; ?>
<section class="posts-container">
   <h1 class="heading">Liked Posts</h1>
   <div class="box-container">
      <?php
      $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND post_id != 0 AND content_id = 0");
      $select_likes->execute([$user_id]);
      if ($select_likes->rowCount() > 0) {
         while ($fetch_likes = $select_likes->fetch(PDO::FETCH_ASSOC)) {
            $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE post_id = ?");
            $select_posts->execute([$fetch_likes['post_id']]);
            if ($select_posts->rowCount() > 0) {
               while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                  if ($fetch_posts['status'] != 'deactive') {
                     $post_id = $fetch_posts['post_id'];
                     $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
                     $count_post_likes->execute([$post_id]);
                     $total_post_likes = $count_post_likes->rowCount();
                     $author_name = "Unknown";
                     $author_id = null;
                     $author_role = "";
                     if (!empty($fetch_posts['admin_id'])) {
                        $author_id = $fetch_posts['admin_id'];
                        $get_admin = $conn->prepare("SELECT name FROM `admin` WHERE admin_id = ?");
                        $get_admin->execute([$author_id]);
                        if ($get_admin->rowCount() > 0) {
                           $admin = $get_admin->fetch(PDO::FETCH_ASSOC);
                           $author_name = $admin['name'];
                           $author_role = "admin";
                        }
                     }
                     elseif (!empty($fetch_posts['user_id'])) {
                        $author_id = $fetch_posts['user_id'];
                        $get_user = $conn->prepare("SELECT name FROM `users` WHERE user_id = ?");
                        $get_user->execute([$author_id]);
                        if ($get_user->rowCount() > 0) {
                           $user = $get_user->fetch(PDO::FETCH_ASSOC);
                           $author_name = $user['name'];
                           $author_role = "user";
                        }
                     }
      ?>
                     <form class="box" method="post">
                        <input type="hidden" name="post_id" value="<?= $post_id; ?>">
                        <div class="post-admin">
                           <i class="fas fa-user"></i>
                           <div>
                              <a href="author_posts.php?author=<?= urlencode($author_name); ?>&role=<?= $author_role; ?>">
                                 <?= htmlspecialchars($author_name); ?>
                              </a>
                              <div><?= $fetch_posts['date']; ?></div>
                           </div>
                        </div>
                        <?php if ($fetch_posts['image'] != ''): ?>
                           <img src="uploaded_img/<?= $fetch_posts['image']; ?>" class="post-image" alt="">
                        <?php endif; ?>
                        <div class="post-title"><?= htmlspecialchars($fetch_posts['title']); ?></div>
                        <div class="post-content content-150"><?= htmlspecialchars($fetch_posts['content']); ?></div>
                        <a href="view_post.php?post_id=<?= $post_id; ?>" class="inline-btn">Read More</a>
                        <div class="icons">
                           <a href="view_post.php?post_id=<?= $post_id; ?>"><i class="fas fa-comment"></i><span>(<?= $total_post_likes; ?>)</span></a>
                           <button type="submit" name="like_post">
                              <i class="fas fa-heart" style="<?= ($total_post_likes > 0) ? 'color:red;' : ''; ?>"></i>
                              <span>(<?= $total_post_likes; ?>)</span>
                           </button>
                        </div>
                     </form>
      <?php
                  }
               }
            }
            else {
               echo '<p class="empty">Post Not Found!</p>';
            }
         }
      }
      else {
         echo '<p class="empty">No Liked Posts Available!</p>';
      }
      ?>
   </div>
</section>
<?php include 'components/footer.php'; ?>
<script src="script.js"></script>
</body>
</html>