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
        header('location:../../job/login.php');
        exit();
    }
    try {
        $stmt = $conn->prepare("SELECT SUM(total_price) AS total_pendings FROM `orders` WHERE payment_status = 'pending'");
        $stmt->execute();
        $total_pendings = $stmt->fetch(PDO::FETCH_ASSOC)['total_pendings'] ?? 0;
        $stmt = $conn->prepare("SELECT SUM(total_price) AS total_completed FROM `orders` WHERE payment_status = 'completed'");
        $stmt->execute();
        $total_completed = $stmt->fetch(PDO::FETCH_ASSOC)['total_completed'] ?? 0;
        $counts = [
            'orders' => "SELECT COUNT(*) AS count FROM `orders`",
            'accounts' => "SELECT COUNT(*) AS count FROM `users`",
            'accounts' => "SELECT COUNT(*) AS count FROM `users`",
            'messages' => "SELECT COUNT(*) AS count FROM `contact`"
        ];
        $stats = [];
        foreach ($counts as $key => $query) {
            $stmt = $conn->query($query);
            $stats[$key] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
        }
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
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="dashboard">
        <h1 class="title">Dashboard</h1>
        <div class="box-container">
            <div class="box">
                <h3><?= '₹' . htmlspecialchars($total_pendings) . '/-' ?></h3>
                <p>Total Pendings</p>
            </div>
            <div class="box">
                <h3><?= '₹' . htmlspecialchars($total_completed) . '/-' ?></h3>
                <p>Completed Payments</p>
            </div>
            <div class="box">
                <h3><?= htmlspecialchars($stats['orders']) ?></h3>
                <p>Order Placed</p>
            </div>
            <div class="box">
                <h3><?= htmlspecialchars($stats['accounts']) ?></h3>
                <p>Total Users</p>
            </div>
            <div class="box">
                <h3><?= htmlspecialchars($stats['messages']) ?></h3>
                <p>New Messages</p>
            </div>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>