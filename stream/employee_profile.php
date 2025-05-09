<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
   if (isset($_POST['employee_fetch'])) {
      $employee_email = $_POST['employee_email'];
      $employee_email = filter_var($employee_email, FILTER_SANITIZE_STRING);
      $select_employee = $conn->prepare('SELECT * FROM `employees` WHERE email = ?');
      $select_employee->execute([$employee_email]);
      $fetch_employee = $select_employee->fetch(PDO::FETCH_ASSOC);
      $employee_id = $fetch_employee['employee_id'];
      $count_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ?");
      $count_playlists->execute([$employee_id]);
      $total_playlists = $count_playlists->rowCount();
      $count_contents = $conn->prepare("SELECT * FROM `contents` WHERE employee_id = ?");
      $count_contents->execute([$employee_id]);
      $total_contents = $count_contents->rowCount();
      $count_likes = $conn->prepare("SELECT * FROM `likes` WHERE employee_id = ?");
      $count_likes->execute([$employee_id]);
      $total_likes = $count_likes->rowCount();
      $count_comments = $conn->prepare("SELECT * FROM `comments` WHERE employee_id = ?");
      $count_comments->execute([$employee_id]);
      $total_comments = $count_comments->rowCount();
   }
   else {
      header('location:creators.php');
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Creator's Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="employee-profile">
      <h1 class="heading">Profile Details</h1>
      <div class="details">
         <div class="employee">
            <img src="../uploaded_files/employee_images/<?= $fetch_employee['image']; ?>" alt="">
            <h3><?= $fetch_employee['name']; ?></h3>
            <span><?= $fetch_employee['profession']; ?></span>
         </div>
         <div class="flex">
            <p>Total Playlists : <span><?= $total_playlists; ?></span></p>
            <p>Total Videos : <span><?= $total_contents; ?></span></p>
            <p>Total Likes : <span><?= $total_likes; ?></span></p>
            <p>Total Comments : <span><?= $total_comments; ?></span></p>
         </div>
      </div>
   </section>
   <section class="playlists">
      <h1 class="heading">Latest Playlists</h1>
      <div class="box-container">
         <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ? AND status = ?");
         $select_playlists->execute([$employee_id, 'active']);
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
            echo '<p class="empty">No Videos Added Yet!</p>';
         }
         ?>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="js/script.js"></script>
</body>
</html>