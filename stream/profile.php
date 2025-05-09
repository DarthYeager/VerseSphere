<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
   $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND content_id IS NOT NULL AND post_id IS NULL");
   $select_likes->execute([$user_id]);
   $total_likes = $select_likes->rowCount();
   $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ? AND content_id IS NOT NULL AND post_id IS NULL");
   $select_comments->execute([$user_id]);
   $total_comments = $select_comments->rowCount();
   $select_bookmark = $conn->prepare("SELECT * FROM `bookmarks` WHERE user_id = ?");
   $select_bookmark->execute([$user_id]);
   $total_bookmarked = $select_bookmark->rowCount();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="profile">
      <h1 class="heading">Profile Details</h1>
      <div class="details">
         <div class="user">
            <img src="../uploaded_files/user_images/<?= $fetch_profile['image']; ?>" alt="">
            <h3><?= $fetch_profile['name']; ?></h3>
            <p>Viewer</p>
            <a href="update.php" class="inline-btn">Update Profile</a>
         </div>
         <div class="box-container">
            <div class="box">
               <div class="flex">
                  <i class="fas fa-bookmark"></i>
                  <div>
                     <h3><?= $total_bookmarked; ?></h3>
                     <span>Saved Playlists</span>
                  </div>
               </div>
               <a href="playlist.php" class="inline-btn">View Playlists</a>
            </div>
            <div class="box">
               <div class="flex">
                  <i class="fas fa-heart"></i>
                  <div>
                     <h3><?= $total_likes; ?></h3>
                     <span>Liked Videos</span>
                  </div>
               </div>
               <a href="likes.php" class="inline-btn">View Liked</a>
            </div>
            <div class="box">
               <div class="flex">
                  <i class="fas fa-comment"></i>
                  <div>
                     <h3><?= $total_comments; ?></h3>
                     <span>Video Comments</span>
                  </div>
               </div>
               <a href="comments.php" class="inline-btn">View Comments</a>
            </div>
         </div>
      </div>
   </section>
   <footer class="footer">
      &copy; copyright @ <?= date('Y'); ?> by <span>Jai Pandey</span> | All Rights Reserved!
   </footer>
   <script src="js/script.js"></script>
</body>
</html>