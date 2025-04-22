<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="contents-container">
      <h1 class="heading">Content Categories</h1>
      <div class="box-container">
         <?php
         $select_contents = $conn->prepare("SELECT * FROM `contents` WHERE category = ? AND status = ?");
         $select_contents->execute([$category, 'active']);
         if ($select_contents->rowCount() > 0) {
            while ($fetch_contents = $select_posts->fetch(PDO::FETCH_ASSOC)) {
               $content_id = $fetch_contents['content_id'];
               $creator_name = 'Unknown';
               if (!empty($fetch_contents['employee_id'])) {
                  $get_employee = $conn->prepare("SELECT name FROM `employees` WHERE employee_id = ?");
                  $get_employee->execute([$fetch_content['employee_id']]);
                  if ($get_employee->rowCount() > 0) {
                     $creator_data = $get_employee->fetch(PDO::FETCH_ASSOC);
                     $creator_name = $creator_data['name'];
                  }
               }
               $count_content_comments = $conn->prepare("SELECT * FROM `comments` WHERE content_id = ?");
               $count_content_comments->execute([$content_id]);
               $total_content_comments = $count_content_comments->rowCount();
               $count_content_likes = $conn->prepare("SELECT * FROM `likes` WHERE content_id = ?");
               $count_content_likes->execute([$content_id]);
               $total_content_likes = $count_content_likes->rowCount();
               $confirm_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND content_id = ?");
               $confirm_likes->execute([$user_id, $content_id]);
         ?>
               <form class="box" method="post">
                  <input type="hidden" name="content_id" value="<?= $content_id; ?>">
                  <div class="post-admin">
                     <i class="fas fa-user"></i>
                     <div>
                        <a href="author_posts.php?author=<?= urlencode($author_name); ?>"><?= $author_name; ?></a>
                        <div><?= $fetch_posts['date']; ?></div>
                     </div>
                  </div>
                  <?php if ($fetch_posts['image'] != '') { ?>
                     <img src="uploaded_files/<?= $fetch_posts['image']; ?>" class="post-image" alt="">
                  <?php } ?>
                  <div class="post-title"><?= $fetch_posts['title']; ?></div>
                  <div class="post-content content-150"><?= $fetch_posts['content']; ?></div>
                  <a href="view_post.php?post_id=<?= $post_id; ?>" class="inline-btn">read more</a>
                  <div class="icons">
                     <a href="watch_video.php?get_id=<?= $content_id; ?>"><i class="fas fa-comment"></i><span>(<?= $total_post_comments; ?>)</span></a>
                     <button type="submit" name="like_content">
                        <i class="fas fa-heart" style="<?= ($confirm_likes->rowCount() > 0) ? 'color:var(--red);' : ''; ?>"></i>
                        <span>(<?= $total_content_likes; ?>)</span>
                     </button>
                  </div>
               </form>
         <?php
            }
         }
         else {
            echo '<p class="empty">No Videos Found For This Category!</p>';
         }
         ?>
      </div>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="script.js"></script>
</body>
</html>