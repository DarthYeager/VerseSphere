<?php
    include '../components/connect.php';
    session_start();
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    }
    else {
        $user_id = '';
    }
    $alert = [];
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);
        $password = sha1($_POST['password']);
        $password = filter_var($password, FILTER_SANITIZE_STRING);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
            $select_user->execute([$email, $password]);
            $row = $select_user->fetch(PDO::FETCH_ASSOC);
            if ($select_user->rowCount() > 0) {
                $update_stmt = $conn->prepare("UPDATE users SET status = 'Active Now' WHERE user_id = :user_id");
                $updated = $update_stmt->execute(['user_id' => $row['user_id']]);
                if ($updated) {
                    $_SESSION['user_id'] = $row['user_id'];
                    header('location: home.php');
                    exit;
                }
            } else {
                $alert[] = 'Incorrect username or password!';
            }
        } else {
            $alert[] = "$email is not a valid email!";
        }
    }
    
    if (isset($_SESSION['user_id'])) {
        header("location: home.php");
        exit;
    }
?>    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Welcome Back</title>
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h3>Welcome Back</h3>
            <?php 
                if (!empty($alert)) {
                    foreach ($alert as $message) {
                        echo '<div class="alert">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
                    }
                }
            ?>
            <input type="email" name="email" placeholder="Enter Email" class="box" required>
            <input type="password" name="password" placeholder="Enter Password" class="box" required>
            <input type="submit" name="submit" class="btn" value="Start Chatting">
            <p>Don't have an account? <a href="index.php">Register Now</a></p>
        </form>
    </div>
</body>
</html>