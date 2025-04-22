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
    
    $check_cart_query = "SELECT * FROM `cart` WHERE name = :name AND user_id = :user_id";
    $stmt = $conn->prepare($check_cart_query);
    $stmt->execute(['name' => $product_name, 'user_id' => $user_id]);
    
    if ($stmt->rowCount() > 0) {
        $message[] = 'Already Added To Cart';
    }
    else {
        $insert_cart_query = "INSERT INTO `cart` (user_id, name, author, category, description, price, quantity, image) VALUES (:user_id, :name, :author, :category, :description, :price, :quantity, :image)";
        $stmt = $conn->prepare($insert_cart_query);
        $stmt->execute([
            'user_id' => $user_id,
            'name' => $product_name,
            'author' => $product_author,
            'category' => $product_category,
            'description' => $product_description,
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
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
                    <a href="category.php?category=fiction" class="links">Fiction</a>
                    <a href="category.php?category=non-fiction" class="links">Non-Fiction</a>
                    <a href="category.php?category=biographies and memoirs" class="links">Biographies & Memoirs</a>
                    <a href="category.php?category=self-help and personal development" class="links">Self-Help & Personal Development</a>
                    <a href="category.php?category=educational and academic" class="links">Educational & Academic</a>
                    <a href="all_category.php" class="btn">View All</a>
                </div>
            </div>
            <div class="box">
                <p>Authors</p>
                <div class="flex-box">
                    <?php
                    $select_authors = $conn->prepare("SELECT DISTINCT author FROM `products` WHERE author != '' LIMIT 10");
                    $select_authors->execute();
                    if ($select_authors->rowCount() > 0) {
                        while ($fetch_authors = $select_authors->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                            <a href="author_posts.php?author=<?= urlencode($fetch_authors['author']); ?>" class="links"><?= htmlspecialchars($fetch_authors['author']); ?></a>
                    <?php
                        }
                    } else {
                        echo '<p class="empty">No Authors Found!</p>';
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
            $stmt = $conn->query("SELECT * FROM products ORDER BY product_id");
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
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>