<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Bookmarks</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="courses">
      <h1 class="heading">Bookmarked Playlists</h1>
      <div class="box-container">
         <?php
         $select_bookmark = $conn->prepare("SELECT * FROM `bookmarks` WHERE user_id = ?");
         $select_bookmark->execute([$user_id]);
         if ($select_bookmark->rowCount() > 0) {
            while ($fetch_bookmark = $select_bookmark->fetch(PDO::FETCH_ASSOC)) {
               $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE playlist_id = ? AND status = ? ORDER BY date DESC");
               $select_playlists->execute([$fetch_bookmark['playlist_id'], 'active']);
               if ($select_playlists->rowCount() > 0) {
                  while ($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)) {
                     $playlist_id = $fetch_playlist['playlist_id'];
                     $select_employee = $conn->prepare("SELECT * FROM `employees` WHERE employee_id = ?");
                     $select_employee->execute([$fetch_course['employee_id']]);
                     $fetch_employee = $select_employee->fetch(PDO::FETCH_ASSOC);
         ?>
                     <div class="box">
                        <div class="employee">
                           <img src="../uploaded_files/employee_images<?= $fetch_employee['image']; ?>" alt="">
                           <div>
                              <h3><?= $fetch_employee['name']; ?></h3>
                              <span><?= $fetch_course['date']; ?></span>
                           </div>
                        </div>
                        <img src="uploaded_files/<?= $fetch_course['thumb']; ?>" class="thumb" alt="">
                        <h3 class="title"><?= $fetch_course['title']; ?></h3>
                        <a href="playlist.php?get_id=<?= $course_id; ?>" class="inline-btn">View Playlist</a>
                     </div>
         <?php
                  }
               } else {
                  echo '<p class="empty">No Playlist Found!</p>';
               }
            }
         } else {
            echo '<p class="empty">Nothing Bookmarked Yet!</p>';
         }
         ?>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="js/script.js"></script>
</body>
</html>