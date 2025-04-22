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
    } else {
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
    <title>Search Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="heading-7">
        <h3>Search Page</h3>
        <p><a href="home.php">Home</a> / Search </p>
    </div>
    <section class="search-form">
        <form action="" method="post">
            <input type="text" name="search" placeholder="search products..." class="box">
            <input type="submit" name="submit" value="search" class="btn">
        </form>
    </section>
    <section class="products" style="padding-top: 0;">
        <div class="box-container">
            <?php
                if (isset($_POST['submit'])) {
                    $search_item = "%" . $_POST['search'] . "%";
                    $select_products_query = "SELECT * FROM `products` WHERE name LIKE :search";
                    $stmt = $conn->prepare($select_products_query);
                    $stmt->execute(['search' => $search_item]);
                    
                    if ($stmt->rowCount() > 0) {
                        while ($fetch_products = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <form action="" method="post" class="box">
                <input type="hidden" name="product_name" value="<?= htmlspecialchars($fetch_products['name']) ?>">
                <input type="hidden" name="product_author" value="<?= htmlspecialchars($fetch_products['author']) ?>">
                <input type="hidden" name="product_category" value="<?= htmlspecialchars($fetch_products['category']) ?>">
                <input type="hidden" name="product_description" value="<?= htmlspecialchars($fetch_products['description']) ?>">
                <input type="hidden" name="product_price" value="<?= $fetch_products['price'] ?>">
                <input type="hidden" name="product_type" value="<?= $fetch_products['price'] > 0 ? 'paid' : 'free' ?>">
                <input type="hidden" name="book" value="<?= $fetch_products['book'] ?>">
                <input type="hidden" name="product_image" value="<?= htmlspecialchars($fetch_products['image']) ?>">

                <img src="../employees/partner_managers/books/<?= htmlspecialchars($fetch_products['image']) ?>" alt="">
                <div class="name"><?= htmlspecialchars($fetch_products['name']) ?></div>
                <div class="author"><strong>Author:</strong> <?= htmlspecialchars($fetch_products['author']) ?></div>
                <div class="category"><strong>Category:</strong> <?= htmlspecialchars($fetch_products['category']) ?></div>
                <div class="desc"><?= htmlspecialchars($fetch_products['description']) ?></div>

                <?php if ($fetch_products['price'] > 0): ?>
                    <div class="price">₹<?= $fetch_products['price']; ?>/-</div>
                    <label style="display:block; font-weight:bold; margin:6px 0;">Quantity:</label>
                    <input type="number" name="product_quantity" class="qty" min="1" max="99" value="1" required>
                    <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
                <?php elseif (!empty($fetch_products['book'])): ?>
                    <div class="free">Free</div>
                    <a href="../employees/partner_managers/books/<?= htmlspecialchars($fetch_products['book']) ?>" class="btn" download>Download PDF</a>
                <?php else: ?>
                    <div class="price">Free</div>
                    <div class="empty">No book file attached</div>
                <?php endif; ?>
            </form>
            <?php
                        }
                    } else {
                        echo '<p class="empty">No Result Found!</p>';
                    }
                } else {
                    echo '<p class="empty">Search Something!</p>';
                }
            ?>
        </div>     
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>