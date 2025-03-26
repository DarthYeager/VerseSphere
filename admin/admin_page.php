<?php
    include '../components/connect.php';
    session_start();
    $admin_id = $_SESSION['admin_id'] ?? null;
    if (!$admin_id) {
        header('location:login.php');
        exit;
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
            'products' => "SELECT COUNT(*) AS count FROM `products`",
            'users' => "SELECT COUNT(*) AS count FROM `users` WHERE user_type = 'user'",
            'admins' => "SELECT COUNT(*) AS count FROM `users` WHERE user_type = 'admin'",
            'accounts' => "SELECT COUNT(*) AS count FROM `users`",
            'messages' => "SELECT COUNT(*) AS count FROM `message`"
        ];
        $stats = [];
        foreach ($counts as $key => $query) {
            $stmt = $conn->query($query);
            $stats[$key] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
        }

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
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="admin_style.css?v=time()">
</head>
<body>
    <?php include 'admin_header.php'; ?>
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
                <h3><?= htmlspecialchars($stats['products']) ?></h3>
                <p>Products Added</p>
            </div>
            <div class="box">
                <h3><?= htmlspecialchars($stats['users']) ?></h3>
                <p>Normal Users</p>
            </div>
            <div class="box">
                <h3><?= htmlspecialchars($stats['admins']) ?></h3>
                <p>Admin Users</p>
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
    <script src="admin_script.js"></script>
</body>
</html>