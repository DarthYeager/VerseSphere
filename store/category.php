<?php
include '../components/connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
   header('location: ../login.php');
   exit();
}

$user_id = $_SESSION['user_id'];
$category = isset($_GET['category']) ? $_GET['category'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category - <?= htmlspecialchars($category) ?></title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
   <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
<?php include 'header.php'; ?>
<section class="products">
   <h1 class="title">Books in "<?= htmlspecialchars($category) ?>"</h1>
   <div class="box-container">
      <?php
      $stmt = $conn->prepare("SELECT * FROM `products` WHERE category = ? ORDER BY product_id DESC");
      $stmt->execute([$category]);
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
            <input type="hidden" name="product_image" value="<?= $product['image'] ?>">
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
         echo '<p class="empty">No products found in this category!</p>';
      }
      ?>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>