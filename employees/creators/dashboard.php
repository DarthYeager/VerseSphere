<?php
   include '../../components/connect.php';
   if (isset($_COOKIE['employee_id'])) {
      $employee_id = $_COOKIE['employee_id'];
   }
   else {
      header('location:../../job/login.php'); 
      exit();
   }
   $select_profile = $conn->prepare("SELECT * FROM `employees` WHERE employee_id = ?");
   $select_profile->execute([$employee_id]);
   $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
   $select_contents = $conn->prepare("SELECT * FROM `contents` WHERE employee_id = ?");
   $select_contents->execute([$employee_id]);
   $total_contents = $select_contents->rowCount();
   $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ?");
   $select_playlists->execute([$employee_id]);
   $total_playlists = $select_playlists->rowCount();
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
   <title>Dashboard</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include 'admin_header.php'; ?>
   <section class="dashboard">
      <h1 class="heading">Dashboard</h1>
      <div class="box-container">
         <div class="box">
            <h3>Welcome!</h3>
            <p><?= $fetch_profile['name']; ?></p>
            <a href="profile.php" class="btn">View Profile</a>
         </div>
         <div class="box">
            <h3><?= $total_contents; ?></h3>
            <p>Total Contents</p>
            <a href="add_content.php" class="btn">Add New Content</a>
         </div>
         <div class="box">
            <h3><?= $total_playlists; ?></h3>
            <p>Total Playlists</p>
            <a href="add_playlist.php" class="btn">Add New Playlist</a>
         </div>
         <div class="box">
            <h3><?= $total_likes; ?></h3>
            <p>Total Likes</p>
            <a href="contents.php" class="btn">View Contents</a>
         </div>
         <div class="box">
            <h3><?= $total_comments; ?></h3>
            <p>Total Comments</p>
            <a href="comments.php" class="btn">View Comments</a>
         </div>
         <div class="box">
            <h3>Quick Select</h3>
            <p>Login or Register</p>
            <div class="flex-btn">
               <a href="../../job/login.php" class="option-btn">Login</a>
               <a href="../../job/register.php" class="option-btn">Register</a>
            </div>
         </div>
      </div>
   </section>
   <?php include '../../components/footer.php'; ?>
   <script src="admin_script.js"></script>
</body>
</html>