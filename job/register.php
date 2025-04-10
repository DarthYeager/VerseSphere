<?php
    include '../components/connect.php';
    session_start();
    $employee_id = $_SESSION['employee_id'] ?? '';
    $message = [];
    $success_msg = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $employee_id = unique_id();
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $pass = filter_var(sha1($_POST['pass']), FILTER_SANITIZE_STRING);
        $cpass = filter_var(sha1($_POST['c_pass']), FILTER_SANITIZE_STRING);
        $image = $_FILES['image']['name'] ?? '';
        $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';
        $image_folder = '../uploaded_files/employee_images/';
        $image_path = $image_folder . $image;
        if (!empty($image)) {
            if (!file_exists($image_path)) {
                move_uploaded_file($image_tmp_name, $image_path);
            }
            else {

            }
            
        }
        else {
            $image = '';
        }
        $verify_email = $conn->prepare("SELECT * FROM `employees` WHERE email = ?");
        $verify_email->execute([$email]);
        if ($verify_email->rowCount() > 0) {
            $message[] = 'Email already taken!';
        }
        elseif ($pass !== $cpass) {
            $message[] = 'Confirm password does not match!';
        }
        else {
            $insert_employee = $conn->prepare("INSERT INTO `employees` (employee_id, name, email, password, image) VALUES (?, ?, ?, ?, ?)");
            $insert_employee->execute([$employee_id, $name, $email, $pass, $image]);
            $success_msg[] = 'Registered successfully!';
            $verify_employee = $conn->prepare("SELECT * FROM `employees` WHERE email = ? AND password = ? LIMIT 1");
            $verify_employee->execute([$email, $pass]);
            $row = $verify_employee->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                setcookie('employee_id', $row['employee_id'], time() + (30 * 24 * 60 * 60), '/');
                header('Location: login.php');
                exit;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <div class="account-form-container">
        <section class="account-form">
            <form action="" method="post" enctype="multipart/form-data">
                <h3>Create New Account!</h3>
                <input type="text" name="name" required maxlength="20" placeholder="Enter your name" class="input">
                <input type="email" name="email" required maxlength="50" placeholder="Enter your email" class="input">
                <input type="password" name="pass" required maxlength="20" placeholder="Enter your password" class="input">
                <input type="password" name="c_pass" required maxlength="20" placeholder="Confirm your password" class="input">
                <p class="placeholder">Profile pic</p>
                <input type="file" name="image" class="box" accept="image/*" required>
                <p>Already have an Account? <a href="login.php">Login Now</a></p>
                <input type="submit" value="Register Now" class="btn">
            </form>
        </section>
    </div>
    <?php include 'job_footer.php'; ?>
    <?php if (!empty($message)) { 
        foreach ($message as $msg) { ?>
            <div class="message">
                <span><?= htmlspecialchars($msg); ?></span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>
    <?php }} ?>
    <?php if (!empty($success_msg)) { 
        foreach ($success_msg as $msg) { ?>
            <div class="success-message">
                <span><?= htmlspecialchars($msg); ?></span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>
    <?php }} ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
</body>
</html>