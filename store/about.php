<?php
    include '../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: ../login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php';?>
    <div class="heading-1">
        <h3>About Us</h3>
        <p><a href="home.php">Home</a> / About</p>
    </div>
    <section class="about">
        <div class="flex">
            <div class="image">
                <img src="about-img.jpg" alt="">
            </div>
            <div class="content">
                <h3>Why Choose Us?</h3>
                <p>At our Book Store, we’re more than just an online shop — we are a thriving reading community. Whether you're a casual reader, a passionate learner, or an author looking to share your work, our platform offers something for everyone. We bring together a vast and diverse collection of books across genres, handpicked recommendations, and a user-friendly experience that makes browsing, purchasing, and reviewing seamless. With verified ratings, community discussions, and personalized suggestions, we help you discover your next favorite read. Plus, our platform supports independent creators, offering a space to publish and sell e-books, tutorials, and educational content directly to readers. Join us and explore a store built by readers, for readers.</p>
                <a href="contact.php" class="btn">Contact Us</a>
            </div>
        </div>
    </section>
    <section class="reviews">
        <h1 class="title">User's Reviews</h1>
        <div class="box-container">
        <?php
            $select_reviews = $conn->prepare("SELECT reviews.*, users.name AS user_name, users.image AS user_image FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE reviews.platform = ? ORDER BY reviews.date DESC");
            $select_reviews->execute(['Store']);
            if($select_reviews->rowCount() > 0){
                while($review = $select_reviews->fetch(PDO::FETCH_ASSOC)){
                $name = htmlspecialchars($review['user_name']);
                $image = !empty($review['user_image']) ? '../uploaded_files/user_images/'.$review['user_image'] : '../uploaded_files/avatar-312603_960_720.png';
                $description = htmlspecialchars($review['description']);
                $rating = (int)$review['rating'];
        ?>
            <div class="box">
                <img src="<?= $image; ?>" alt="<?= $name; ?>">
                <p><?= $description; ?></p>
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
                <h3><?= $name; ?></h3>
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
            <a href="../rating_system/add_review.php?user_id=<?= $user_id; ?>&profession=Store" class="btn">Add Review</a>
        </div>
    </section>
    <section class="authors">
        <h1 class="title">Great Authors</h1>
        <div class="box-container">
            <div class="box">
                <img src="author images/author-1.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>Stephen K Dirk</h3>
            </div>
            <div class="box">
                <img src="author images/author-2.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>Jamie Rowling</h3>
            </div>
            <div class="box">
                <img src="author images/author-3.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>Maggie Swift</h3>
            </div>
            <div class="box">
                <img src="author images/author-4.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>Sukhwant Singh</h3>
            </div>
            <div class="box">
                <img src="author images/author-5.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>George Martin</h3>
            </div>
            <div class="box">
                <img src="author images/author-6.png" alt="">
                <div class="share">
                <a href="#" class="fab fa-facebook-f"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
                </div>
                <h3>Sanaya Khan</h3>
            </div>
        </div>
    </section>
    <?php include 'footer.php';?>
    <script src="script.js"></script>
</body>
</html>