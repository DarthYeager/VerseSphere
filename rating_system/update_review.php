<?php
   session_start();
   include '../components/connect.php';
   $get_id = $_GET['get_id'] ?? '';
   $platform = $_GET['platform'] ?? '';
   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
      $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
      $rating = filter_var($_POST['rating'], FILTER_SANITIZE_STRING);
      $update_review = $conn->prepare("UPDATE `reviews` SET rating = ?, description = ? WHERE review_id = ?");
      $update_review->execute([$rating, $description, $get_id]);
      $success_msg[] = 'Review Updated!';
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Review</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
   <section class="flex">
      <a class="logo">VerseSphere</a>
   </section>
</header>
<section class="account-form">
   <?php
      $select_review = $conn->prepare("SELECT * FROM `reviews` WHERE review_id = ? LIMIT 1");
      $select_review->execute([$get_id]);
      if ($select_review->rowCount() > 0) {
         $fetch_review = $select_review->fetch(PDO::FETCH_ASSOC);
   ?>
   <form action="" method="post">
      <h3>Edit Review (<?= htmlspecialchars($fetch_review['platform']) ?>)</h3>
      <p class="placeholder">Review Description</p>
      <textarea name="description" class="box" placeholder="Enter Review Description" maxlength="1000" cols="30" rows="10" required><?= htmlspecialchars($fetch_review['description']); ?></textarea>
      <p class="placeholder">Review Rating <span>*</span></p>
      <select name="rating" class="box" required>
         <option value="<?= $fetch_review['rating']; ?>" selected hidden><?= $fetch_review['rating']; ?> - Current</option>
         <option value="1">1 - Poor</option>
         <option value="2">2 - Fair</option>
         <option value="3">3 - Good</option>
         <option value="4">4 - Very Good</option>
         <option value="5">5 - Excellent</option>
      </select>
      <input type="submit" value="Update Review" name="submit" class="btn">
      <a href="all_reviews.php?platform=<?= urlencode($platform); ?>" class="option-btn">Go Back</a>
   </form>
   <?php
      } else {
         echo '<p class="empty">Review Not Found!</p>';
      }
   ?>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alers.php'; ?>
</body>
</html>