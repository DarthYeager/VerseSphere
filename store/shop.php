<?php
include '../components/connect.php';
session_start();
$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
    exit();
}
if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];
    
    $check_cart_query = "SELECT * FROM `cart` WHERE name = :name AND user_id = :user_id";
    $stmt = $conn->prepare($check_cart_query);
    $stmt->execute(['name' => $product_name, 'user_id' => $user_id]);
    
    if ($stmt->rowCount() > 0) {
        $message[] = 'Already Added To Cart';
    }
    else {
        $insert_cart_query = "INSERT INTO `cart` (user_id, name, price, quantity, image) VALUES (:user_id, :name, :price, :quantity, :image)";
        $stmt = $conn->prepare($insert_cart_query);
        $stmt->execute([
            'user_id' => $user_id,
            'name' => $product_name,
            'price' => $product_price,
            'quantity' => $product_quantity,
            'image' => $product_image
        ]);
        $message[] = 'Product Added To Cart!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="heading-2">
        <h3>Our Shop</h3>
        <p><a href="home.php">Home</a> / Shop</p>
    </div>
    <section class="home-grid">
        <div class="box-container">
            <div class="box">
                <p>Categories</p>
                <div class="flex-box">
                    <a href="category.php?category=nature" class="links">Nature</a>
                    <a href="category.php?category=education" class="links">Education</a>
                    <a href="category.php?category=business" class="links">Business</a>
                    <a href="category.php?category=travel" class="links">Travel</a>
                    <a href="category.php?category=news" class="links">News</a>
                    <a href="category.php?category=gaming" class="links">Gaming</a>
                    <a href="category.php?category=sports" class="links">Sports</a>
                    <a href="category.php?category=design" class="links">Design</a>
                    <a href="category.php?category=fashion" class="links">Fashion</a>
                    <a href="category.php?category=personal" class="links">Personal</a>
                    <a href="all_category.php" class="btn">View All</a>
                </div>
            </div>
            <div class="box">
                <p>Authors</p>
                <div class="flex-box">
                    <?php
                    $select_authors = $conn->prepare("SELECT DISTINCT name FROM `admin` LIMIT 10");
                    $select_authors->execute();
                    if ($select_authors->rowCount() > 0) {
                        while ($fetch_authors = $select_authors->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                            <a href="author_posts.php?author=<?= $fetch_authors['name']; ?>" class="links"><?= $fetch_authors['name']; ?></a>
                    <?php
                        }
                    } else {
                        echo '<p class="empty">no posts added yet!</p>';
                    }
                    ?>
                    <a href="authors.php" class="btn">View All</a>
                </div>
            </div>
        </div>
    </section>
    <section class="products">
        <h1 class="title">Latest Products</h1>
        <div class="box-container">
            <?php
                $select_products_query = "SELECT * FROM `products`";
                $stmt = $conn->query($select_products_query);
                
                if ($stmt->rowCount() > 0) {
                    while ($fetch_products = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <form action="" method="post" class="box">
                <img src="<?php echo $fetch_products['image']; ?>" alt="">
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
            ?>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>