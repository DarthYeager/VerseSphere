<?php
   include '../../components/connect.php';
   if (isset($_COOKIE['employee_id'])) {
      $employee_id = $_COOKIE['employee_id'];
   }
   else {
      $employee_id = '';
      header('location:../../job/login.php');
   }
   $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ?");
   $select_playlists->execute([$employee_id]);
   $total_playlists = $select_playlists->rowCount();
   $select_contents = $conn->prepare("SELECT * FROM `contents` WHERE employee_id = ?");
   $select_contents->execute([$employee_id]);
   $total_contents = $select_contents->rowCount();
   $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE employee_id = ?");
   $select_likes->execute([$employee_id]);
   $total_likes = $select_likes->rowCount();
   $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE employee_id = ?");
   $select_comments->execute([$employee_id]);
   $total_comments = $select_comments->rowCount();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include 'admin_header.php'; ?>
   <section class="admin-profile" style="min-height: calc(100vh - 19rem);">
      <h1 class="heading">Profile Details</h1>
      <div class="details">
         <div class="admin">
            <img src="../../uploaded_files/employee_images/<?= $fetch_profile['image']; ?>" alt="">
            <h3><?= $fetch_profile['name']; ?></h3>
            <span><?= $fetch_profile['profession']; ?></span>
            <a href="update.php" class="inline-btn">Update Profile</a>
         </div>
         <div class="flex">
            <div class="box">
               <span><?= $total_playlists; ?></span>
               <p>total playlists</p>
               <a href="playlists.php" class="btn">View Playlists</a>
            </div>
            <div class="box">
               <span><?= $total_contents; ?></span>
               <p>Total Videos</p>
               <a href="contents.php" class="btn">View Contents</a>
            </div>
            <div class="box">
               <span><?= $total_likes; ?></span>
               <p>Total Likes</p>
               <a href="contents.php" class="btn">View Contents</a>
            </div>
            <div class="box">
               <span><?= $total_comments; ?></span>
               <p>Total Comments</p>
               <a href="comments.php" class="btn">View Comments</a>
            </div>
         </div>
      </div>
   </section>
   <?php include '../../components/footer.php'; ?>
   <script src="admin_script.js"></script>
</body>
</html>