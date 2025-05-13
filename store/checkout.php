<?php
    include '../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: ../login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
    if (isset($_POST['order_btn'])) {
        $name = $_POST['name'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $method = $_POST['method'];
        $address = 'Flat No.' . $_POST['flat'] . ', ' . $_POST['street'] . ', ' . $_POST['city'] . ', ' . $_POST['country'] . ' - ' . $_POST['pin_code'];
        $placed_on = date('D-M-Y');
        $cart_total = 0;
        $cart_products = [];
        try {
            $stmt = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $stmt->execute([$user_id]);
            if ($stmt->rowCount() > 0) {
                while ($cart_item = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';
                    $sub_total = $cart_item['price'] * $cart_item['quantity'];
                    $cart_total += $sub_total;
                }
            }
            $total_products = implode(', ', $cart_products);
            if ($cart_total == 0) {
                $message[] = 'Your cart is empty';
            }
            else {
                if ($method == 'paytm') {
                    $_SESSION['payment_order'] = [
                        'ORDER_ID' => 'ORDS' . rand(10000, 99999999),
                        'CUST_ID' => $user_id,
                        'TXN_AMOUNT' => $cart_total,
                        'name' => $name,
                        'number' => $number,
                        'email' => $email,
                        'address' => $address,
                        'total_products' => $total_products,
                        'placed_on' => $placed_on
                    ];
                    header('Location: ../store/PaytmKit/pgRedirect.php');
                    exit();
                }
                else {
                    $stmt = $conn->prepare("SELECT * FROM `orders` WHERE name = ? AND number = ? AND email = ? AND method = ? AND address = ? AND total_products = ? AND total_price = ?");
                    $stmt->execute([$name, $number, $email, $method, $address, $total_products, $cart_total]);
                    if ($stmt->rowCount() > 0) {
                        $message[] = 'Order Already Placed!';
                    }
                    else {
                        $stmt = $conn->prepare("INSERT INTO `orders` (user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $cart_total, $placed_on]);
                        $message[] = 'Order Placed Successfully!';
                        $stmt = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
                        $stmt->execute([$user_id]);
                    }
                }
            }
        }
        catch (PDOException $e) {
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
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="heading-5">
        <h3>Checkout</h3>
        <p><a href="home.php">Home</a> / Checkout</p>
    </div>
    <section class="display-order">
        <?php
            $grand_total = 0;
            $stmt = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $stmt->execute([$user_id]);

            if ($stmt->rowCount() > 0) {
                while ($fetch_cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                    $grand_total += $total_price;
        ?>
        <p> <?php echo htmlspecialchars($fetch_cart['name']); ?> <span>(<?php echo '₹' . $fetch_cart['price'] . '/-' . ' x ' . $fetch_cart['quantity']; ?>)</span> </p>
        <?php
                }
            } else {
                echo '<p class="empty">Your Cart is Empty</p>';
            }
        ?>
        <div class="grand-total"> Grand Total : <span>₹<?php echo $grand_total; ?>/-</span></div>
    </section>
    <section class="checkout">
        <form action="" method="post">
            <h3>Place Your Order</h3>
            <div class="flex">
                <div class="inputBox">
                    <span>Your Name :</span>
                    <input type="text" name="name" required placeholder="Enter Your Name">
                </div>
                <div class="inputBox">
                    <span>Your Number :</span>
                    <input type="number" name="number" required placeholder="Enter Your Number">
                </div>
                <div class="inputBox">
                    <span>Your Email :</span>
                    <input type="email" name="email" required placeholder="Enter Your Email">
                </div>
                <div class="inputBox">
                    <span>Payment Method :</span>
                    <select name="method">
                        <option value="cash on delivery">Cash on Delivery</option>
                        <option value="paytm">Paytm</option>
                    </select>
                </div>
                <div class="inputBox">
                    <span>Address Line 01 :</span>
                    <input type="number" min="0" name="flat" required placeholder="e.g. Flat No.">
                </div>
                <div class="inputBox">
                    <span>Address Line 02 :</span>
                    <input type="text" name="street" required placeholder="e.g. Street Name ">
                </div>
                <div class="inputBox">
                    <span>City :</span>
                    <input type="text" name="city" required placeholder="e.g. New Delhi ">
                </div>
                <div class="inputBox">
                    <span>State :</span>
                    <input type="text" name="state" required placeholder="e.g. Delhi ">
                </div>
                <div class="inputBox">
                    <span>Pin Code :</span>
                    <input type="number" min="0" name="pin_code" required placeholder="e.g. 123456 ">
                </div>
                <div class="inputBox">
                    <span>Country :</span>
                    <input type="text" name="country" required placeholder="e.g. India ">
                </div>
            </div>
            <input type="submit" value="Order Now" class="btn" name="order_btn">
        </form>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>