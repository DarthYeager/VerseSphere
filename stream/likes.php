<?php
   include '../components/connect.php';
   if (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   }
   if (isset($_POST['remove'])) {
      if ($user_id != '') {
         $content_id = $_POST['content_id'];
         $content_id = filter_var($content_id, FILTER_SANITIZE_STRING);
         $verify_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND content_id = ?");
         $verify_likes->execute([$user_id, $content_id]);
         if ($verify_likes->rowCount() > 0) {
            $remove_likes = $conn->prepare("DELETE FROM `likes` WHERE user_id = ? AND content_id = ?");
            $remove_likes->execute([$user_id, $content_id]);
            $message[] = 'Removed From Likes!';
         }
      }
      else {
         $message[] = 'Please Login First!';
      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Liked Videos</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <section class="liked-videos">
      <h1 class="heading">Liked Videos</h1>
      <div class="box-container">
         <?php
         $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND content_id != 0 AND post_id = 0");
         $select_likes->execute([$user_id]);
         if ($select_likes->rowCount() > 0) {
            while ($fetch_likes = $select_likes->fetch(PDO::FETCH_ASSOC)) {
               $select_contents = $conn->prepare("SELECT * FROM `contents` WHERE content_id = ? ORDER BY date DESC");
               $select_contents->execute([$fetch_likes['content_id']]);
               if ($select_contents->rowCount() > 0) {
                  while ($fetch_contents = $select_contents->fetch(PDO::FETCH_ASSOC)) {
                     $select_employees = $conn->prepare("SELECT * FROM `employees` WHERE employee_id = ?");
                     $select_employees->execute([$fetch_contents['employee_id']]);
                     $fetch_employee = $select_employees->fetch(PDO::FETCH_ASSOC);
         ?>
                     <div class="box">
                        <div class="employee">
                           <img src="../uploaded_files/employee_images/<?= $fetch_employee['image']; ?>" alt="">
                           <div>
                              <h3><?= $fetch_employee['name']; ?></h3>
                              <span><?= $fetch_contents['date']; ?></span>
                           </div>
                        </div>
                        <img src="uploaded_files/<?= $fetch_contents['thumb']; ?>" alt="" class="thumb">
                        <h3 class="title"><?= $fetch_contents['title']; ?></h3>
                        <form action="" method="post" class="flex-btn">
                           <input type="hidden" name="content_id" value="<?= $fetch_contents['content_id']; ?>">
                           <a href="watch_video.php?get_id=<?= $fetch_contents['content_id']; ?>" class="inline-btn">Watch Video</a>
                           <input type="submit" value="Remove" class="inline-delete-btn" name="remove">
                        </form>
                     </div>
         <?php
                  }
               }
               else {
                  echo '<p class="emtpy">Content Was Not Found!</p>';
               }
            }
         }
         else {
            echo '<p class="empty">Nothing Added To Likes Yet!</p>';
         }
         ?>
      </div>
   </section>
   <?php include '../components/footer.php'; ?>
   <script src="js/script.js"></script>
</body>
</html>