<?php
   include '../components/connect.php';
   if(isset($_COOKIE['user_id'])){
      $user_id = $_COOKIE['user_id'];
   }
   else{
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
   <title>About</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'components/user_header.php'; ?>
<section class="about">
   <div class="row">
      <div class="image">
         <img src="images/about-img.svg" alt="">
      </div>
      <div class="content">
         <h3>Why Choose Us?</h3>
         <p>Our platform empowers creators and viewers alike, offering a space to share knowledge, spark discussions, and build a vibrant reading-focused community. With easy video uploads, interactive features like comments and reviews, and dedicated categories for book lovers and learners, we make streaming both meaningful and enjoyable. Whether you're here to learn, teach, or simply explore, we’re built for your voice.</p>
         <a href="playlist.php" class="inline-btn">Our Playlists</a>
      </div>
   </div>
   <div class="box-container">
      <div class="box">
         <i class="fas fa-circle-play"></i>
         <div>
            <h3>+1k</h3>
            <span>Playlists</span>
         </div>
      </div>

      <div class="box">
         <i class="fas fa-users"></i>
         <div>
            <h3>+25k</h3>
            <span>Viewers</span>
         </div>
      </div>

      <div class="box">
         <i class="fas fa-user-tie"></i>
         <div>
            <h3>+5k</h3>
            <span>Content Creators</span>
         </div>
      </div>
   </div>

</section>

<section class="reviews">
   <h1 class="heading">User's Reviews</h1>
   <div class="box-container">
   <?php
            $select_reviews = $conn->prepare("SELECT reviews.*, users.name AS user_name, users.image AS user_image FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE reviews.platform = ? ORDER BY reviews.date DESC");
            $select_reviews->execute(['Stream']);
            if($select_reviews->rowCount() > 0){
                while($review = $select_reviews->fetch(PDO::FETCH_ASSOC)){
                $name = htmlspecialchars($review['user_name']);
                $image = !empty($review['user_image']) ? '../uploaded_files/user_images/'.$review['user_image'] : '../uploaded_files/avatar-312603_960_720.png';
                $description = htmlspecialchars($review['description']);
                $rating = (int)$review['rating'];
        ?>
      <div class="box">
         <p><?= $description; ?></p>
         <div class="user">
            <img src="<?= $image; ?>" alt="<?= $name; ?>">
            <div>
               <h3><?= $name; ?></h3>
               <div class="stars">
               <?php
                        for($i = 1; $i <= 5; $i++){
                            if($i <= $rating){
                                echo '<i class="fas fa-star"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                    ?>
               </div>
            </div>
         </div>
      </div>
      <?php
                }
            }
            else {
                echo '<p class="empty">No Reviews and Ratings Added Yet!</p>';
            }
        ?>
   </div>
   <div class="flex-btn" style="margin-top: 2rem; margin-bottom: 2rem; text-align: center;">
      <a href="rating_system/add_review.php?user_id=<?= $user_id; ?>&profession=Stream" class="btn">Add Review</a>
   </div>
</section>
<?php include '../components/footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>