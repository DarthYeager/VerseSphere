<?php
include '../components/connect.php';
session_start();
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login.php');
    exit();
}
if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    try {
        $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
        $check_cart_numbers->execute([$product_name, $user_id]);

        if ($check_cart_numbers->rowCount() > 0) {
            $message[] = 'Already added to cart';
        } else {
            $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, name, price, quantity, image) VALUES(?, ?, ?, ?, ?)");
            $insert_cart->execute([$user_id, $product_name, $product_price, $product_quantity, $product_image]);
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="home">
        <div class="content">
            <h3>Hand Picked Book to your door.</h3>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Facilis minus rerum, earum vitae veritatis tempora?</p>
            <a href="about.php" class="white-btn">Discover More</a>
        </div> 
    </section>
    <section class="products">
        <h1 class="title">Latest Products</h1>
        <div class="box-container">
            <?php
            try {
                $select_products = $conn->query("SELECT * FROM `products` LIMIT 6");
                if ($select_products->rowCount() > 0) {
                    while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <form action="" method="post" class="box">
                <img src="<?php echo htmlspecialchars($fetch_products['image']); ?>" alt="">
                <div class="name"><?php echo htmlspecialchars($fetch_products['name']); ?></div>
                <div class="price">₹<?php echo htmlspecialchars($fetch_products['price']); ?>/-</div>
                <input type="number" min="1" name="product_quantity" value="1" class="qty">
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($fetch_products['name']); ?>">
                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($fetch_products['price']); ?>">
                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($fetch_products['image']); ?>">
                <input type="submit" value="add to cart" name="add_to_cart" class="btn">
            </form>
            <?php
                    }
                } else {
                    echo '<p class="empty">No Products Added Yet!</p>';
                }
            } catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
            ?>
        </div>
        <div class="load-more" style="margin-top: 2rem; text-align: center;">
            <a href="shop.php" class="option-btn">Load More</a>
        </div>
    </section>
    <section class="about">
        <div class="flex">
            <div class="image">
                <img src="about-img.jpg" alt="">
            </div>
            <div class="content">
                <h3>About Us</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea explicabo ipsum ab rem inventore recusandae pariatur vel facere dolore sint!</p>
                <a href="about.php" class="btn">Read More</a>
            </div>
        </div>
    </section>
    <section class="home-contact">
        <div class="content">
            <h3>Have Any Questions?</h3>
            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Accusantium tempore repellat, aliquam officiis animi similique.</p>
            <a href="contact.php" class="white-btn">Contact Us</a>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>