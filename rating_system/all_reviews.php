<?php
   session_start();
   include '../components/connect.php';
   $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
   $platform = isset($_GET['platform']) ? $_GET['platform'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>All Reviews - <?= htmlspecialchars($platform) ?></title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
   <section class="flex">
      <a class="logo">VerseSphere</a>
   </section>
</header>
<section class="all-posts">
   <div class="heading"><h1><?= htmlspecialchars($platform) ?> Reviews</h1></div>
   <div class="box-container">
   <?php
      $select_reviews = $conn->prepare("SELECT reviews.*, users.name AS reviewer_name, users.image AS reviewer_image 
                                        FROM reviews 
                                        JOIN users ON reviews.user_id = users.user_id 
                                        WHERE reviews.platform = ?");
      $select_reviews->execute([$platform]);
      if ($select_reviews->rowCount() > 0) {
         while ($review = $select_reviews->fetch(PDO::FETCH_ASSOC)) {
   ?>
   <div class="box">
      <img src="../uploaded_files/user_images/<?= htmlspecialchars($review['reviewer_image']); ?>" alt="Reviewer Image" class="image">
      <h3 class="title">By: <?= htmlspecialchars($review['reviewer_name']); ?></h3>
      <p class="total-reviews"><i class="fas fa-star"></i> <span><?= $review['rating']; ?>/5</span></p>
      <p class="description"><?= htmlspecialchars($review['description']); ?></p>
   </div>
   <?php
         }
      } else {
         echo '<p class="empty">No Reviews Found for this Platform!</p>';
      }
   ?>
   </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alers.php'; ?>
</body>
</html>