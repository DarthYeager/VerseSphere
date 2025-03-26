<?php
    include '../components/connect.php';
    session_start();
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        header('location:login.php');
        exit;
    }
    if (isset($_POST['update_cart'])) {
        $cart_id = $_POST['cart_id'];
        $cart_quantity = $_POST['cart_quantity'];
        try {
            $stmt = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
            $stmt->execute([$cart_quantity, $cart_id]);
            $message[] = 'Cart quantity updated!';
        }
        catch (PDOException $e) {
            die('Query failed: ' . $e->getMessage());
        }
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        try {
            $stmt = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
            $stmt->execute([$delete_id]);
            header('location:cart.php');
        }
        catch (PDOException $e) {
            die('Query failed: ' . $e->getMessage());
        }
    }
    if (isset($_GET['delete_all'])) {
        try {
            $stmt = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
            $stmt->execute([$user_id]);
            header('location:cart.php');
        } catch (PDOException $e) {
            die('Query failed: ' . $e->getMessage());
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="heading-4">
        <h3>Shopping Cart</h3>
        <p><a href="home.php">Home</a> / Cart</p>
    </div>
    <section class="shopping-cart">
        <h1 class="title">Products Added</h1>
        <div class="box-container">
            <?php
                $grand_total = 0;
                try {
                    $stmt = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    if ($stmt->rowCount() > 0) {
                        while ($fetch_cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $sub_total = $fetch_cart['quantity'] * $fetch_cart['price'];
                            $grand_total += $sub_total;
            ?>
            <div class="box">
                <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from cart?');"></a>
                <img src="<?php echo htmlspecialchars($fetch_cart['image']); ?>" alt="">
                <div class="name"> <?php echo htmlspecialchars($fetch_cart['name']); ?> </div>
                <div class="price">₹<?php echo $fetch_cart['price']; ?>/-</div>
                <form action="" method="post">
                    <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
                    <input type="number" min="1" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>">
                    <input type="submit" name="update_cart" value="Update" class="option-btn">
                </form>
                <div class="sub-total"> Sub Total : <span>₹<?php echo $sub_total; ?>/-</span></div>
            </div>
            <?php
                        }
                    } else {
                        echo '<p class="empty">Your Cart is Empty</p>';
                    }
                } catch (PDOException $e) {
                    die('Query failed: ' . $e->getMessage());
                }
            ?>
        </div>
        <div style="margin-top: 2rem; text-align: center;">
            <a href="cart.php?delete_all" class="delete-btn <?php echo ($grand_total > 1) ? '' : 'disabled'; ?>" onclick="return confirm('Delete all from cart?');">Delete All</a>
        </div>
        <div class="cart-total">
            <p>Grand Total : <span>₹<?php echo $grand_total; ?>/-</span></p>
            <div class="flex">
                <a href="shop.php" class="option-btn">Continue Shopping</a>
                <a href="checkout.php" class="btn <?php echo ($grand_total > 1) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>