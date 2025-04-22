<?php
    session_start();
    include 'components/connect.php';
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $name = '';
    $email = '';
    try {
        $query = "SELECT name, email FROM `users` WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $name = $user['name'];
            $email = $user['email'];
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
        }
    }
    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
    if (isset($_POST['send'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $msg = $_POST['message'];
        try {
            $stmt = $conn->prepare("SELECT * FROM `contact` WHERE name = ? AND email = ? AND number = ? AND message = ?");
            $stmt->execute([$name, $email, $number, $msg]);
            if ($stmt->rowCount() > 0) {
                $message[] = 'Message Sent Already!';
            }
            else {
                $stmt = $conn->prepare("INSERT INTO `contact`(user_id, name, email, number, message) VALUES(?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $name, $email, $number, $msg]);
                $message[] = 'Message Sent Successfully!';
            }
        }
        catch (PDOException $e) {
            die('Query failed: ' . $e->getMessage());
        }
        if (isset($_POST['add_to_cart'])) {
            $product_name = $_POST['product_name'];
            $product_author = $_POST['product_author'];
            $product_category = $_POST['product_category'];
            $product_description = $_POST['product_description'];
            $product_type = $_POST['product_type'];
            $product_price = ($product_type === 'paid') ? $_POST['product_price'] : 0;
            $book_file = ($product_type === 'free') ? $_FILES['book']['name'] : null;
            $book_tmp_name = ($product_type === 'free') ? $_FILES['book']['tmp_name'] : null;
            $book_folder = ($book_file) ? 'employees/partner_managers/books/' . $book_file : null;
            $product_image = $_POST['product_image'];
            $product_quantity = $_POST['product_quantity'];
            try {
                $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
                $check_cart_numbers->execute([$product_name, $user_id]);
    
                if ($check_cart_numbers->rowCount() > 0) {
                    $message[] = 'Already added to cart';
                }
                else {
                    $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, name, author, category, description, price, quantity, image) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_cart->execute([$user_id, $product_name, $product_author, $product_category, $product_description, $product_price, $product_quantity, $product_image]);
                    $message[] = 'Product added to cart!';
                }
            }
            catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VerseSphere</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="home.php" class="logo">VerseSphere</a>
        <nav class="navbar">
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="store" <?= isset($_SESSION['user_id']) ? '' : 'onclick="redirectToLogin(event)"'; ?>>Store</a></li>
                <li><a href="blog" <?= isset($_SESSION['user_id']) ? '' : 'onclick="redirectToLogin(event)"'; ?>>BlogNexus</a></li>
                <li><a href="stream" <?= isset($_SESSION['user_id']) ? '' : 'onclick="redirectToLogin(event)"'; ?>>VerseMakers</a></li>
                <li><a href="chat" <?= isset($_SESSION['user_id']) ? '' : 'onclick="redirectToLogin(event)"'; ?>>ChatHub</a></li>
                <li>
                    <div id="user-btn" class="fas fa-circle-user"></div>
                </li>
            </ul>
        </nav>
        <div class="user-box">
            <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE user_id = ?");
            $select_profile->execute([$user_id]);
            if ($select_profile->rowCount() > 0) {
                $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
                <img src="uploaded_files/user_images/<?= htmlspecialchars($fetch_profile['image']); ?>" alt="">
                <p>Username: <span><?= htmlspecialchars($fetch_profile['name']); ?></span></p>
                <p>Email: <span><?= htmlspecialchars($fetch_profile['email']); ?></span></p>
                <a href="update.php" class="option-btn">Update Profile</a>
                <br>
                <a href="components/user_logout.php" class="delete-btn">Log Out</a>
            <?php
            } else {
                header("Location: login.php");
                exit();
            }
            ?>
        </div>
    </header>

    <section class="home" id="home">
        <div class="content">
            <h1>"Create. Connect. Commerce."</h1>
            <p>"VerseSphere" is a dynamic platform where creators "write, sell, and connect", transforming ideas into impact through blogging, e-commerce, and community engagement.</p>
            <a href="#about"><button>Discover More</button></a>
        </div>
        <div class="box-container">
            <div class="box">
                <i class="fas fa-shopping-cart"></i>
                <a href="store">
                    <h3>Our Stores</h3>
                </a>
                <p>Browse, Purchase, Review, Discuss, Books, Authors, Categories, Ratings, Collections.</p>
            </div>
            <div class="box">
                <i class="fas fa-users"></i>
                <a href="blog">
                    <h3>Our Communities</h3>
                </a>
                <p>Write, Share, Discuss, Inspire, Create, Explore, Engage, Express, Connect, Discover.</p>
            </div>
            <div class="box">
                <i class="fas fa-circle-play"></i>
                <a href="stream">
                    <h3>Our Contents</h3>
                </a>
                <p>Watch, Create, Discuss, Learn, Engage, Review, Stream, Share, Interact, Inspire.</p>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <h1 class="heading">About Us</h1>
        <h3 class="title">Start your journey with us</h3>
        <div class="row">
            <div class="content">
                <h3>Empowering Readers, Creators, and Learners - All in One Place</h3>
                <?php
                $fullText = "Welcome to VerseSphere, a dynamic and unified platform where creativity meets commerce and community. Our mission is to build an all-in-one ecosystem that connects passionate readers, talented bloggers, insightful educators, and digital entrepreneurs.\nAt VerseSphere, users can explore and purchase books, create and share blogs, upload educational or discussion-based videos, and engage with a like-minded community through real-time chats and reviews. Whether you're here to share knowledge, sell e-books, express opinions, or simply discover valuable content, our platform is tailored to meet your needs.\nWe also offer a Job Portal that supports career opportunities within the platform. From content moderators to support staff, we welcome dedicated individuals who wish to be part of this growing community.\nOur architecture ensures a secure and seamless experience for everyone – whether you're a casual user, a hardworking employee, or an admin managing the platform.\nDriven by creativity and collaboration, VerseSphere is not just a website – it's a digital universe for thinkers, creators, and learners to thrive.";
                $words = explode(" ", $fullText);
                $previewText = implode(" ", array_slice($words, 0, 50)) . "...";
                ?>
                <p id="aboutText"><?= $previewText; ?></p>
                <button id="toggleButton">Learn More</button>
            </div>
            <div class="image">
                <img src="uploaded_files/Bgm.jpg" alt="">
            </div>
        </div>
    </section>

    <section id="teacher" class="teacher">
        <h1 class="heading">Our Content Creators</h1>
        <h3 class="title">Meet Top Video Creators in VerseMakers</h3>
        <div class="card-container">
            <?php
            $select_creators = $conn->prepare("SELECT * FROM `employees` WHERE profession = 'Video Creators'");
            $select_creators->execute();
            $phrases = [
                "I love to make informative videos",
                "Sharing knowledge through visuals is my passion",
                "Showcasing ideas to masses pleases me",
                "I simplify complex topics with engaging content"
            ];
            if ($select_creators->rowCount() > 0) {
                $i = 0;
                while ($creator = $select_creators->fetch(PDO::FETCH_ASSOC)) {
                    $name = htmlspecialchars($creator['name']);
                    $image = htmlspecialchars($creator['image']);
                    $phrase = $phrases[$i % count($phrases)];
                    $i++;
            ?>
                    <div class="card">
                        <img src="uploaded_files/employee_images/<?= $image ?>" alt="uploaded_files/avatar-312603_960_720.png">
                        <h3><?= $name ?></h3>
                        <pi><em><?= $phrase ?></em></pi>
                        <div class="icons">
                            <a href="#" class="fab fa-facebook-f"></a>
                            <a href="#" class="fab fa-x-twitter"></a>
                            <a href="#" class="fab fa-instagram"></a>
                            <a href="#" class="fab fa-github"></a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p class="empty">No Content Creators With Us For Now!</p>';
            }
            ?>
        </div>
    </section>

    <section id="course" class="course">
        <h1 class="heading">Latest Products</h1>
        <h3 class="title">Download Or Purchase Books From Our Platform</h3>
        <div class="box-container">
        <?php
            $stmt = $conn->query("SELECT * FROM products ORDER BY product_id DESC LIMIT 4");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($products) {
                foreach ($products as $product) {
                    ?>
                    <form action="" method="post" class="box">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                        <input type="hidden" name="product_author" value="<?= htmlspecialchars($product['author']) ?>">
                        <input type="hidden" name="product_category" value="<?= htmlspecialchars($product['category']) ?>">
                        <input type="hidden" name="product_description" value="<?= htmlspecialchars($product['description']) ?>">
                        <input type="hidden" name="product_price" value="<?= $product['price'] ?>">
                        <input type="hidden" name="product_type" value="<?= $product['price'] > 0 ? 'paid' : 'free' ?>">
                        <input type="hidden" name="book" value="<?= $product['book'] ?>">
                        <input type="hidden" name="product_image" value="<?= htmlspecialchars($product['image']) ?>">
                        <img src="employees/partner_managers/books/<?= htmlspecialchars($product['image']) ?>" alt="">
                        <div class="name"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="author"><strong>Author:</strong> <?= htmlspecialchars($product['author']) ?></div>
                        <div class="category"><strong>Category:</strong> <?= htmlspecialchars($product['category']) ?></div>
                        <div class="desc"><?= htmlspecialchars($product['description']) ?></div>
                        <?php if ($product['price'] > 0): ?>
                            <div class="price">₹<?= $product['price']; ?>/-</div>
                            <input type="number" name="product_quantity" class="qty" min="1" max="99" value="1" required>
                            <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
                        <?php elseif (!empty($product['book'])): ?>
                            <div class="free">Free</div>
                            <a href="employees/partner_managers/books/<?= htmlspecialchars($product['book']) ?>" class="btn" download>Download PDF</a>
                        <?php else: ?>
                            <div class="price">Free</div>
                            <div class="empty">No book file attached</div>
                        <?php endif; ?>
                    </form>
                    <?php
                }
            } else {
                echo '<p class="empty">No products available!</p>';
            }
            ?>
        </div>
        <div class="load-more" style="margin-top: 2rem; margin-bottom: 2rem; text-align: center;">
            <a href="store/shop.php" class="option-btn">See More</a>
        </div>
    </section>

    <section id="review" class="review">
    <h1 class="heading">Users Review</h1>
    <h3 class="title">What Our Users Say About Us</h3>
    <div class="box-container">
        <?php
            $select_reviews = $conn->prepare("SELECT reviews.*, users.name AS user_name, users.image AS user_image FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE reviews.platform = ? ORDER BY reviews.date DESC");
            $select_reviews->execute(['Home Page']);
            if($select_reviews->rowCount() > 0){
                while($review = $select_reviews->fetch(PDO::FETCH_ASSOC)){
                $name = htmlspecialchars($review['user_name']);
                $image = !empty($review['user_image']) ? 'uploaded_files/user_images/'.$review['user_image'] : 'uploaded_files/avatar-312603_960_720.png';
                $description = htmlspecialchars($review['description']);
                $rating = (int)$review['rating'];
        ?>
            <div class="box">
                <img src="<?= $image; ?>" alt="<?= $name; ?>">
                <h3><?= $name; ?></h3>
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
            </div>
        <?php
                }
            } else {
                echo '<p class="empty">No Reviews and Ratings Added Yet!</p>';
            }
        ?>
    </div>
    <div class="flex-btn" style="margin-top: 2rem; margin-bottom: 2rem; text-align: center;">
        <a href="rating_system/add_review.php?user_id=<?= $user_id; ?>&profession=Home Page" class="option-btn">Add Review</a>
    </div>
    </section>

    <section class="contact" id="contact">
        <h1 class="heading">Contact Us</h1>
        <h3 class="title">We Love Conversations, Let's Talk.</h3>
        <div class="row">
            <div class="image">
                <img src="uploaded_files/Email campaign-cuate.png" alt="">
            </div>
            <div class="form-container">
                <form action="" method="post">
                    <input type="text" name="name" placeholder="Full Name" class="box">
                    <input type="email" name="email" placeholder="Enter Your Email" class="box">
                    <input type="number" name="number" placeholder="Phone Number" class="box">
                    <textarea name="message" class="box" cols="30" rows="10" placeholder="Enter Your Message"></textarea>
                    <input type="submit" value="Send Message" name="send" class="btn">
                </form>
            </div>
        </div>
    </section>

    <section class="footer">
        <div class="icons">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-x-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-youtube"></a>
            <a href="#" class="fab fa-reddit"></a>
        </div>
        <div class="credit">&copy; Copyright @ <?= date('Y'); ?> by <span>Jai Pandey</span> | All Rights Reserved!</div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="main.js"></script>
</body>
</html>