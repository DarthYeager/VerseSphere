<?php
    include '../../components/connect.php';
    session_start();
    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];
        try {
            $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            $name = $employee ? $employee['name'] : '';
            $email = $employee ? $employee['email'] : '';
            $image = $employee ? $employee['image'] : '';
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        header('Location: login.php');
        exit();
    }
    try {
        if (isset($_POST['update_order'])) {
            $order_update_id = $_POST['order_id'];
            $update_payment = $_POST['update_payment'];
            $update_stmt = $conn->prepare("UPDATE `orders` SET payment_status = :payment_status WHERE order_id = :order_id");
            $update_stmt->execute(['payment_status' => $update_payment, 'order_id' => $order_update_id]);
            $message[] = 'Payment status has been updated!';
        }
        if (isset($_GET['delete'])) {
            $delete_id = $_GET['delete'];
            $delete_stmt = $conn->prepare("DELETE FROM `orders` WHERE order_id = :order_id");
            $delete_stmt->execute(['order_id' => $delete_id]);
            header('location:orders.php');
            exit;
        }
        $select_orders = $conn->query("SELECT * FROM `orders`");
        $orders = $select_orders->fetchAll(PDO::FETCH_ASSOC);
    }
    catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php';?>
    <section class="orders">
        <h1 class="title">Placed Orders</h1>
        <div class="box-container">
            <?php if (!empty($orders)) : ?>
                <?php foreach ($orders as $order) : ?>
                    <div class="box">
                        <p>User ID : <span><?= htmlspecialchars($order['user_id']) ?></span></p>
                        <p>Placed On : <span><?= htmlspecialchars($order['placed_on']) ?></span></p>
                        <p>Name : <span><?= htmlspecialchars($order['name']) ?></span></p>
                        <p>Number : <span><?= htmlspecialchars($order['number']) ?></span></p>
                        <p>Email : <span><?= htmlspecialchars($order['email']) ?></span></p>
                        <p>Address : <span><?= htmlspecialchars($order['address']) ?></span></p>
                        <p>Total Products : <span><?= htmlspecialchars($order['total_products']) ?></span></p>
                        <p>Total Price : <span>₹<?= htmlspecialchars($order['total_price']) ?>/-</span></p>
                        <p>Payment Method : <span><?= htmlspecialchars($order['method']) ?></span></p>
                        <form action="" method="post">
                            <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                            <select name="update_payment">
                                <option value="" selected disabled><?= htmlspecialchars($order['payment_status']) ?></option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                            <input type="submit" value="Update" name="update_order" class="option-btn">
                            <a href="orders.php?delete=<?= htmlspecialchars($order['order_id']) ?>" onclick="return confirm('Delete this order?');" class="delete-btn">Delete</a>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="empty">No Orders placed yet!</p>
            <?php endif; ?>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>