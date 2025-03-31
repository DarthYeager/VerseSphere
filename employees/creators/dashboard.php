<?php
   include '../../components/connect.php';
   if (isset($_COOKIE['admin_id'])) {
      $admin_id = $_COOKIE['admin_id'];
   }
   else {
      $admin_id = '';
      header('location:login.php');
   }
   $select_contents = $conn->prepare("SELECT * FROM `contents` WHERE admin_id = ?");
   $select_contents->execute([$admin_id]);
   $total_contents = $select_contents->rowCount();
   $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE admin_id = ?");
   $select_playlists->execute([$admin_id]);
   $total_playlists = $select_playlists->rowCount();
   $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE admin_id = ?");
   $select_likes->execute([$admin_id]);
   $total_likes = $select_likes->rowCount();
   $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE admin_id = ?");
   $select_comments->execute([$admin_id]);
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
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
   <?php include '../components/admin_header.php'; ?>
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
            <p>total likes</p>
            <a href="contents.php" class="btn">View Contents</a>
         </div>
         <div class="box">
            <h3><?= $total_comments; ?></h3>
            <p>total comments</p>
            <a href="comments.php" class="btn">View Comments</a>
         </div>
         <div class="box">
            <h3>Quick Select</h3>
            <p>Login or Register</p>
            <div class="flex-btn">
               <a href="login.php" class="option-btn">Login</a>
               <a href="register.php" class="option-btn">Register</a>
            </div>
         </div>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="../js/admin_script.js"></script>
</body>
</html>