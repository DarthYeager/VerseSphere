<?php 
    include '../components/connect.php';
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('location: login.php');
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $alert = [];
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (isset($_POST['update_profile'])) {
            $update_name = $_POST['update_name'];
            $update_email = $_POST['update_email'];
            $stmt = $conn->prepare("UPDATE users SET name = :name WHERE user_id = :user_id");
            if ($stmt->execute(['name' => $update_name, 'user_id' => $user_id])) {
                $alert[] = "Name updated successfully!";
            }
            if (filter_var($update_email, FILTER_VALIDATE_EMAIL)) {
                $stmt = $conn->prepare("UPDATE users SET email = :email WHERE user_id = :user_id");
                $stmt->execute(['email' => $update_email, 'user_id' => $user_id]);
            }
            else {
                $alert[] = "$update_email is not a valid email!";
            }
            if (!empty($_FILES['update_image']['name'])) {
                $image = $_FILES['update_image']['name'];
                $image_tmp_name = $_FILES['update_image']['tmp_name'];
                $image_folder = '../uploaded_files/user_images/';
                $image_path = $image_folder . $image;
                if ($_FILES['update_image']['size'] > 2000000) {
                    $alert[] = "Image size is too large!";
                }
                else {
                    if (!file_exists($image_path)) {
                        move_uploaded_file($image_tmp_name, $image_path);
                    }
                    $stmt = $conn->prepare("UPDATE users SET image = :image WHERE user_id = :user_id");
                    if ($stmt->execute(['image' => $image, 'user_id' => $user_id])) {
                        header('location: update_profile.php');
                        exit;
                    }
                }
            }
            $main_pass = $row['password'];
            $old_pass = md5($_POST['old_pass']);
            $new_pass = md5($_POST['new_pass']);
            $confirm_pass = md5($_POST['confirm_pass']);
            if (!empty($old_pass) || !empty($new_pass) || !empty($confirm_pass)) {
                if ($old_pass != $main_pass) {
                    $alert[] = "Old password does not match!";
                }
                elseif ($new_pass != $confirm_pass) {
                    $alert[] = "Confirm password does not match!";
                }
                else {
                    $stmt = $conn->prepare("UPDATE users SET password = :password WHERE user_id = :user_id");
                    $stmt->execute(['password' => $confirm_pass, 'user_id' => $user_id]);
                    $alert[] = "Password updated successfully!";
                }
            }
        }
    }
    catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Update Profile</title>
</head>
<body>
    <div class="update-profile">
        <form action="" method="post" enctype="multipart/form-data">
        <img src="../uploaded_files/user_images/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <?php 
                if (!empty($alert)) {
                    foreach ($alert as $message) {
                        echo '<div class="alert">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
                    }
                }
            ?>
            <div class="flex">
                <div class="inputBox">
                    <span>Username :</span>
                    <input type="text" name="update_name" value="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>" class="box">
                    <span>Your Email :</span>
                    <input type="email" name="update_email" value="<?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?>" class="box">
                    <span>Update Your Pic</span>
                    <input type="file" name="update_image" accept="image/*" class="box">
                </div>
                <div class="inputBox">
                    <span>Old Password :</span>
                    <input type="password" name="old_pass" class="box">
                    <span>New Password :</span>
                    <input type="password" name="new_pass" class="box">
                    <span>Confirm Password :</span>
                    <input type="password" name="confirm_pass" class="box">
                </div>
            </div>
            <div class="flex btns">
                <input type="submit" value="Update Profile" name="update_profile" class="btn">
                <a href="home.php" class="delete-btn">Go back</a>
            </div>
        </form>
    </div>
</body>
</html>