<?php
    include '../components/connect.php';
    session_start();
    $employee_id = $_SESSION['employee_id'];
    if (!isset($employee_id)) {
        header('location:login.php');
        exit();
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $delete_query = $conn->prepare("DELETE FROM `employees` WHERE employee_id = ?");
        $delete_query->execute([$delete_id]);
        header('location:admin_users.php');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="admin_style.css?v=time()">
</head>
<body>
    <?php include 'admin_header.php';?>
    <section class="users">
        <h1 class="title">User Accounts</h1>
        <div class="box-container">
            <?php
                $select_users = $conn->query("SELECT * FROM `users`");
                while ($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="box">
                <p>Username: <span><?php echo htmlspecialchars($fetch_users['name']); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($fetch_users['email']); ?></span></p>
                <p>User Type: <span style="color:<?php echo ($fetch_users['user_type'] == 'admin') ? 'var(--orange)' : ''; ?>">
                    <?php echo htmlspecialchars($fetch_users['user_type']); ?></span></p>
                <a href="admin_users.php?delete=<?php echo $fetch_users['user_id']; ?>" onclick="return confirm('Delete this user?');" class="delete-btn">Delete User</a>
            </div>
            <?php
                }
            ?>
        </div>
    </section>
    <script src="admin_script.js"></script>
</body>
</html>