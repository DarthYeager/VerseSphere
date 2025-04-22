<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
   $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ?");
   $select_likes->execute([$user_id]);
   $total_likes = $select_likes->rowCount();
   $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ?");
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
   <title>Home</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="quick-select">
      <h1 class="heading">Quick Options</h1>
      <div class="box-container">
         <?php
         if ($user_id != '') {
         ?>
            <div class="box">
               <h3 class="title">Likes and Comments</h3>
               <p>Total Likes : <span><?= $total_likes; ?></span></p>
               <a href="likes.php" class="inline-btn">View Likes</a>
               <p>Total Comments : <span><?= $total_comments; ?></span></p>
               <a href="comments.php" class="inline-btn">View Comments</a>
               <p>Saved Playlist : <span><?= $total_bookmarked; ?></span></p>
               <a href="bookmark.php" class="inline-btn">View Bookmark</a>
            </div>
         <?php
         } else {
         ?>
            <div class="box" style="text-align: center;">
               <h3 class="title">Please Login Or Register</h3>
               <div class="flex-btn" style="padding-top: .5rem;">
                  <a href="login.php" class="option-btn">Login</a>
                  <a href="register.php" class="option-btn">Register</a>
               </div>
            </div>
         <?php
         }
         ?>
         <div class="box">
            <h3 class="title">Top Categories</h3>
            <div class="flex">
               <a href="search_playlist.php?"><i class="fas fa-code"></i><span>Development</span></a>
               <a href="#"><i class="fas fa-chart-simple"></i><span>Business</span></a>
               <a href="#"><i class="fas fa-pen"></i><span>Design</span></a>
               <a href="#"><i class="fas fa-chart-line"></i><span>Marketing</span></a>
               <a href="#"><i class="fas fa-music"></i><span>Music</span></a>
               <a href="#"><i class="fas fa-camera"></i><span>Photography</span></a>
               <a href="#"><i class="fas fa-cog"></i><span>Software</span></a>
               <a href="#"><i class="fas fa-vial"></i><span>Science</span></a>
            </div>
         </div>
         <div class="box">
            <h3 class="title">Popular Topics</h3>
            <div class="flex">
               <a href="#"><i class="fab fa-html5"></i><span>HTML</span></a>
               <a href="#"><i class="fab fa-css3"></i><span>CSS</span></a>
               <a href="#"><i class="fab fa-js"></i><span>JavaScript</span></a>
               <a href="#"><i class="fab fa-react"></i><span>React</span></a>
               <a href="#"><i class="fab fa-php"></i><span>PHP</span></a>
               <a href="#"><i class="fab fa-bootstrap"></i><span>Bootstrap</span></a>
            </div>
         </div>
         <div class="box employee">
            <h3 class="title">Become Creator</h3>
            <p>Share knowledge, inspire minds, and grow your audience with videos.</p>
            <a href="../job/register.php" class="inline-btn">Get Started</a>
         </div>
      </div>
   </section>
   <section class="playlists">
      <h1 class="heading">Latest Playlists</h1>
      <div class="box-container">
         <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE status = ? ORDER BY date DESC LIMIT 6");
         $select_playlists->execute(['active']);
         if ($select_playlists->rowCount() > 0) {
            while ($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)) {
               $playlist_id = $fetch_playlist['playlist_id'];
               $select_employee = $conn->prepare("SELECT * FROM `employees` WHERE employee_id = ?");
               $select_employee->execute([$fetch_playlist['employee_id']]);
               $fetch_employee = $select_employee->fetch(PDO::FETCH_ASSOC);
         ?>
               <div class="box">
                  <div class="employee">
                     <img src="../uploaded_files/employee_images/<?= $fetch_employee['image']; ?>" alt="">
                     <div>
                        <h3><?= $fetch_employee['name']; ?></h3>
                        <span><?= $fetch_playlist['date']; ?></span>
                     </div>
                  </div>
                  <img src="uploaded_files/<?= $fetch_playlist['thumb']; ?>" class="thumb" alt="">
                  <h3 class="title"><?= $fetch_playlist['title']; ?></h3>
                  <a href="playlist.php?get_id=<?= $playlist_id; ?>" class="inline-btn">View Playlist</a>
               </div>
         <?php
            }
         } else {
            echo '<p class="empty">No Playlists Added Yet!</p>';
         }
         ?>
      </div>
      <div class="more-btn">
         <a href="videos.php" class="inline-option-btn">View More</a>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="js/script.js"></script>
</body>
</html>