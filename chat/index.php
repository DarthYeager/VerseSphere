<?php
    include '../components/connect.php';
    session_start();
    if(isset($_SESSION['user_id'])){
       $user_id = $_SESSION['user_id'];
    }
    else{
       $user_id = '';
    }
    $image_rename = 'default-avatar.png';
    $alert = [];
    if (isset($_POST['submit'])) {
        try {
            $ran_id = rand(time(), 1000000000);
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $cpassword = $_POST['cpassword'];
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                if (!empty($_FILES['image']['name'])) {
                    $image = $_FILES['image']['name'];
                    $image_size = $_FILES['image']['size'];
                    $image_tmp_name = $_FILES['image']['tmp_name'];
                    $image_rename = uniqid() . '-' . $image;
                    $image_folder = 'uploaded_files/' . $image_rename;
                }
                $status = 'Active Now';
                $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
                $stmt->execute(['email' => $email]);
                if ($stmt->rowCount() > 0) {
                    $alert[] = "User already exists!";
                }
                else {
                    if ($password !== $cpassword) {
                        $alert[] = "Passwords do not match!";
                    }
                    elseif (!empty($_FILES['image']['name']) && $image_size > 2000000) {
                        $alert[] = "Image size is too large!";
                    }
                    else {
                        $stmt = $conn->prepare("INSERT INTO users (user_id, name, email, password, image, status) 
                                                VALUES (:user_id, :name, :email, :password, :image, :status)");
                        $inserted = $stmt->execute([
                            'user_id' => $ran_id,
                            'name' => $name,
                            'email' => $email,
                            'password' => $password,
                            'image' => $image_rename,
                            'status' => $status
                        ]);
                        if ($inserted) {
                            if (!empty($_FILES['image']['name'])) {
                                move_uploaded_file($image_tmp_name, $image_folder);
                            }
                            header('location: login.php');
                            exit;
                        }
                        else {
                            $alert[] = "Connection failed, please retry!";
                        }
                    }
                }
            } else {
                $alert[] = "$email is not a valid email!";
            }
        }
        catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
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
    <title>Create Account</title>
</head>
<body>
    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data">
            <h3>Create Account</h3>
            <?php 
                if (!empty($alert)) {
                    foreach ($alert as $message) {
                        echo '<div class="alert">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
                    }
                }
            ?>
            <input type="text" name="name" placeholder="Enter Name" class="box" required>
            <input type="email" name="email" placeholder="Enter Email" class="box" required>
            <input type="password" name="password" placeholder="Enter Password" class="box" required>
            <input type="password" name="cpassword" placeholder="Confirm Password" class="box" required>
            <input type="file" name="image" class="box" accept="image/*">
            <input type="submit" name="submit" class="btn" value="Start Chatting">
            <p>Already have an account? <a href="login.php">Login Now</a></p>
        </form>
    </div>
</body>
</html>