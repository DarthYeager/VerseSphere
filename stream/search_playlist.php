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
   <title>Playlists</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="playlists">
      <h1 class="heading">Search Results</h1>
      <div class="box-container">
         <?php
         if (isset($_POST['search_playlist']) or isset($_POST['search_playlist_btn'])) {
            $search_playlist = $_POST['search_playlist'];
            $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE title LIKE '%{$search_playlist}%' AND status = ?");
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
            }
            else {
               echo '<p class="empty">No Playlists found!</p>';
            }
         }
         else {
            echo '<p class="empty">Please Search Something!</p>';
         }
         ?>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="js/script.js"></script>
</body>
</html>