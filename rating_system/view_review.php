<?php
   session_start();
   include '../components/connect.php';
   $get_id = isset($_GET['get_id']) ? $_GET['get_id'] : '';
   if (isset($_POST['delete_review'])) {
      $delete_id = filter_var($_POST['delete_id'], FILTER_SANITIZE_STRING);
      $verify_delete = $conn->prepare("SELECT * FROM `reviews` WHERE review_id = ?");
      $verify_delete->execute([$delete_id]);
      if ($verify_delete->rowCount() > 0) {
         $delete_review = $conn->prepare("DELETE FROM `reviews` WHERE review_id = ?");
         $delete_review->execute([$delete_id]);
         $success_msg[] = 'Review Deleted!';
      }
      else {
         $warning_msg[] = 'Review Already Deleted!';
      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Platform Reviews</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<header class="header">
   <section class="flex">
      <a class="logo">VerseSphere</a>
   </section>
</header>
<body>
<section class="view-reviews">
   <div class="heading">
      <h1>User Rating Details</h1>
      <a href="all_posts.php" class="inline-option-btn">All Reviews</a>
   </div>
   <?php
   $select_user = $conn->prepare("SELECT * FROM `users` WHERE user_id = ? LIMIT 1");
   $select_user->execute([$get_id]);
   if ($select_user->rowCount() > 0) {
      $fetch_user = $select_user->fetch(PDO::FETCH_ASSOC);
      $total_ratings = $rating_1 = $rating_2 = $rating_3 = $rating_4 = $rating_5 = 0;
      $select_ratings = $conn->prepare("SELECT * FROM `reviews` WHERE user_id = ?");
      $select_ratings->execute([$fetch_user['user_id']]);
      $total_reviews = $select_ratings->rowCount();
      while ($fetch_rating = $select_ratings->fetch(PDO::FETCH_ASSOC)) {
         $total_ratings += $fetch_rating['rating'];
         ${"rating_" . $fetch_rating['rating']}++;
      }
      $average = ($total_reviews > 0) ? round($total_ratings / $total_reviews, 1) : 0;
   ?>
   <div class="row">
      <div class="col">
         <img src="../uploaded_files/user_images/<?= htmlspecialchars($fetch_user['image']); ?>" alt="" class="image">
         <h3 class="title"><?= htmlspecialchars($fetch_user['name']); ?></h3>
      </div>
      <div class="col">
         <div class="flex">
            <div class="total-reviews">
               <h3><?= $average; ?> <i class="fas fa-star"></i></h3>
               <p><?= $total_reviews; ?> Reviews Submitted</p>
            </div>
            <div class="total-ratings">
               <?php for ($i = 5; $i >= 1; $i--): ?>
               <p>
                  <?php for ($j = 1; $j <= $i; $j++): ?><i class="fas fa-star"></i><?php endfor; ?>
                  <span><?= ${"rating_$i"}; ?></span>
               </p>
               <?php endfor; ?>
            </div>
         </div>
      </div>
   </div>
   <?php } else {
      echo '<p class="empty">User not found!</p>';
   } ?>
</section>
<section class="reviews-container">
   <div class="heading">
      <h1>User Experience Reviews</h1>
      <a href="add_review.php" class="inline-btn">Add Review</a>
   </div>
   <div class="box-container">
   <?php
   $select_reviews = $conn->prepare("SELECT reviews.*, users.name AS user_name, users.image AS user_image FROM reviews JOIN users ON reviews.user_id = users.user_id ORDER BY date DESC");
   $select_reviews->execute();
   if ($select_reviews->rowCount() > 0) {
      while ($fetch_review = $select_reviews->fetch(PDO::FETCH_ASSOC)) {
   ?>
   <div class="box" <?= ($fetch_review['user_id'] == $get_id) ? 'style="order: -1;"' : ''; ?>>
      <div class="user">
         <?php if (!empty($fetch_review['user_image'])): ?>
            <img src="../uploaded_files/user_images/<?= htmlspecialchars($fetch_review['user_image']); ?>" alt="">
         <?php else: ?>
            <h3><?= strtoupper(substr(htmlspecialchars($fetch_review['user_name']), 0, 1)); ?></h3>
         <?php endif; ?>
         <div>
            <p><?= htmlspecialchars($fetch_review['user_name']); ?></p>
            <span><?= htmlspecialchars($fetch_review['date']); ?></span>
         </div>
      </div>
      <div class="ratings">
         <p style="background:
            <?php
               if ($fetch_review['rating'] == 1) echo 'var(--red)';
               elseif ($fetch_review['rating'] <= 3) echo 'var(--orange)';
               else echo 'var(--main-color)';
            ?>;">
            <i class="fas fa-star"></i> <span><?= $fetch_review['rating']; ?></span>
         </p>
      </div>
      <h3 class="title"><?= htmlspecialchars($fetch_review['platform']); ?></h3>
      <?php if (!empty($fetch_review['description'])): ?>
         <p class="description"><?= htmlspecialchars($fetch_review['description']); ?></p>
      <?php endif; ?>
      <?php if ($fetch_review['user_id'] == $get_id): ?>
         <form action="" method="post" class="flex-btn">
            <input type="hidden" name="delete_id" value="<?= $fetch_review['review_id']; ?>">
            <a href="update_review.php?get_id=<?= $fetch_review['review_id']; ?>" class="inline-option-btn">Edit Review</a>
            <input type="submit" name="delete_review" class="inline-delete-btn" value="Delete Review" onclick="return confirm('Delete This Review?');">
         </form>
      <?php endif; ?>
   </div>
   <?php
      }
   } else {
      echo '<p class="empty">No Reviews Added Yet!</p>';
   }
   ?>
   </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alers.php'; ?>
</body>
</html>