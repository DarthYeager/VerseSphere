<?php
    include '../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: ../login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
    if (isset($_POST['add_to_cart'])) {
        $product_name = $_POST['product_name'];
        $product_author = $_POST['product_author'];
        $product_category = $_POST['product_category'];
        $product_description = $_POST['product_description'];
        $product_type = $_POST['product_type'];
        $product_price = ($product_type === 'paid') ? $_POST['product_price'] : 0;
        $book_file = ($product_type === 'free') ? $_FILES['book']['name'] : null;
        $book_tmp_name = ($product_type === 'free') ? $_FILES['book']['tmp_name'] : null;
        $book_folder = ($book_file) ? '../employees/partner_managers/books/' . $book_file : null;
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
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="home">
        <div class="content">
            <h3>Hand Picked Book to your door.</h3>
            <p>Welcome to our vibrant online bookstore — discover, read, and review books from every genre imaginable!</p>
            <a href="about.php" class="white-btn">Discover More</a>
        </div> 
    </section>
    <section class="products">
        <h1 class="title">Latest Products</h1>
        <div class="box-container">
            <?php
            $stmt = $conn->query("SELECT * FROM products ORDER BY product_id DESC LIMIT 12");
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
                        <img src="../employees/partner_managers/books/<?= htmlspecialchars($product['image']) ?>" alt="">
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
                            <a href="../employees/partner_managers/books/<?= htmlspecialchars($product['book']) ?>" class="btn" download>Download PDF</a>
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
    </section>
    <section class="about">
        <div class="flex">
            <div class="image">
                <img src="about-img.jpg" alt="">
            </div>
            <div class="content">
                <h3>About Us</h3>
                <p>Discover, explore, and purchase a wide range of books across genres. Support authors, share reviews, and enjoy reading digitally.</p>
                <a href="about.php" class="btn">Read More</a>
            </div>
        </div>
    </section>
    <section class="home-contact">
        <div class="content">
            <h3>Have Any Questions?</h3>
            <p>Have questions or feedback? Reach out to us—we are here to help and hear from you!</p>
            <a href="contact.php" class="white-btn">Contact Us</a>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>