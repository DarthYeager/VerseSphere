<?php
   session_start();
   include '../components/connect.php';
   $user_id = $_SESSION['user_id'] ?? '';
   $platform = isset($_GET['profession']) ? filter_var($_GET['profession'], FILTER_SANITIZE_STRING) : '';
   if ($platform == '') {
      header('Location: ../login.php');
      exit();
   }
   if (isset($_POST['submit'])) {
      if ($user_id != '') {
         $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
         $rating = filter_var($_POST['rating'], FILTER_SANITIZE_STRING);
         $get_user = $conn->prepare("SELECT name, image FROM `users` WHERE user_id = ? LIMIT 1");
         $get_user->execute([$user_id]);
         if ($get_user->rowCount() > 0) {
            $user_data = $get_user->fetch(PDO::FETCH_ASSOC);
            $user_name = $user_data['name'];
            $user_image = $user_data['image'];
            $verify_review = $conn->prepare("SELECT * FROM `reviews` WHERE platform = ? AND user_id = ?");
            $verify_review->execute([$platform, $user_id]);
            if ($verify_review->rowCount() > 0) {
               $warning_msg[] = 'You Have Already Submitted A Review For This Platform!';
            }
            else {
               $add_review = $conn->prepare("INSERT INTO `reviews` (user_id, platform, rating, description) VALUES (?, ?, ?, ?)");
               $add_review->execute([$user_id, $platform, $rating, $description]);
               $success_msg[] = 'Review Submitted Successfully!';
            }
         }
         else {
            $warning_msg[] = 'User Not Found!';
         }
      }
      else {
         $warning_msg[] = 'Please Login To Submit A Review!';
      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Review - <?= ucfirst($platform); ?></title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
   <section class="flex">
      <a class="logo">VerseSphere</a>
   </section>
</header>
<section class="account-form">
   <form action="" method="post">
      <h3>Share Your Experience for: <span style="color:var(--main-color);"><?= ucfirst($platform); ?></span></h3>
      <p class="placeholder">Your Review</p>
      <textarea name="description" class="box" placeholder="Describe Your Experience..." maxlength="1000" cols="30" rows="10" required></textarea>
      <p class="placeholder">Your Rating <span>*</span></p>
      <select name="rating" class="box" required>
         <option value="" disabled selected>Select rating</option>
         <option value="1">1 - Poor</option>
         <option value="2">2 - Fair</option>
         <option value="3">3 - Good</option>
         <option value="4">4 - Very Good</option>
         <option value="5">5 - Excellent</option>
      </select>
      <input type="submit" value="Submit Review" name="submit" class="btn">
      <a href="view_reviews.php?platform=<?= $platform; ?>" class="option-btn">Go Back</a>
   </form>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
<?php include 'components/alers.php'; ?>
</body>
</html>