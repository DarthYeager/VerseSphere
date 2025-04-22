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
   <section class="employees">
      <h1 class="heading">Content Creators</h1>
      <form action="" method="post" class="search-employee">
         <input type="text" name="search_employee" maxlength="100" placeholder="Search Creator..." required>
         <button type="submit" name="search_employee_btn" class="fas fa-search"></button>
      </form>
      <div class="box-container">
         <?php
         if (isset($_POST['search_employee']) or isset($_POST['search_employee_btn'])) {
            $search_employee = $_POST['search_employee'];
            $select_employees = $conn->prepare("SELECT * FROM `employees` WHERE profession = 'Video Creators' AND name LIKE '%{$search_employee}%'");
            $select_employees->execute();
            if ($select_employees->rowCount() > 0) {
               while ($fetch_employee = $select_employees->fetch(PDO::FETCH_ASSOC)) {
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
         ?>
                  <div class="box">
                     <div class="employee">
                        <img src="../uploaded_files/employee_images/<?= $fetch_employee['image']; ?>" alt="">
                        <div>
                           <h3><?= $fetch_employee['name']; ?></h3>
                           <span><?= $fetch_employee['profession']; ?></span>
                        </div>
                     </div>
                     <p>Playlists : <span><?= $total_playlists; ?></span></p>
                     <p>Total Videos : <span><?= $total_contents ?></span></p>
                     <p>Total Likes : <span><?= $total_likes ?></span></p>
                     <p>Total Comments : <span><?= $total_comments ?></span></p>
                     <form action="employee_profile.php" method="post">
                        <input type="hidden" name="employee_email" value="<?= $fetch_employee['email']; ?>">
                        <input type="submit" value="view profile" name="employee_fetch" class="inline-btn">
                     </form>
                  </div>
         <?php
               }
            }
            else {
               echo '<p class="empty">No Results Found!</p>';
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