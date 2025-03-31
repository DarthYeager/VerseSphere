<?php
    include '../components/connect.php';
    session_start();
    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];
        try {
            $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($employee) {
                $name = $employee['name'];
            }
            else {
                $name = '';
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        $employee_id = '';
        $name = '';
    }
    if (isset($_POST['submit'])) {
        $employee_id = unique_id();
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);
        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_STRING);
        $pass = sha1($_POST['pass']);
        $pass = filter_var($pass, FILTER_SANITIZE_STRING);
        $cpass = sha1($_POST['cpass']);
        $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);
        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $rename = unique_id() . '.' . $ext;
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_files/' . $rename;
        if (!empty($image)) {
            if ($image_size > 2000000) {
                $message[] = 'Image size is too large!';
            }
            else {
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        }
        else {
            $rename = '';
        }
        $verify_email = $conn->prepare("SELECT * FROM `employees` WHERE email = ?");
        $verify_email->execute([$email]);
        if ($verify_email->rowCount() > 0) {
            $message[] = 'Email already taken!';
        }
        else {
            if ($pass != $cpass) {
                $message[] = 'Confirm passowrd not matched!';
            }
            else {
                $insert_employee = $conn->prepare("INSERT INTO employees`(employee_id, name, email, password, image) VALUES(?,?,?,?,?)");
                $insert_employee->execute([$employee_id, $name, $email, $pass, $rename]);
                move_uploaded_file($image_tmp_name, $image_folder);
                $success_msg[] = 'Registered successfully!';
                $verify_employee = $conn->prepare("SELECT * FROM `employees` WHERE email = ? AND password = ? LIMIT 1");
                $verify_employee->execute([$email, $pass]);
                $row = $verify_employee->fetch(PDO::FETCH_ASSOC);
                if ($verify_user->rowCount() > 0) {
                    setcookie('employee_id', $row['employee_id'], time() + 60 * 60 * 24 * 30, '/');
                    header('location:login.php');
                }
            }
        }
    }
    if(isset($message)){
        foreach($message as $message){
           echo '
           <div class="message">
              <span>'.$message.'</span>
              <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
           </div>
           ';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
                <input type="text" required name="name" maxlength="20" placeholder="Enter your name" class="input">
                <input type="email" required name="email" maxlength="50" placeholder="Enter your email" class="input">
                <input type="password" required name="pass" maxlength="20" placeholder="Enter your password" class="input">
                <input type="password" required name="c_pass" maxlength="20" placeholder="Confirm your password" class="input">
                <p class="placeholder">Profile pic</p>
                <input type="file" name="image" class="box" accept="image/*" required class="box">
                <p>Already have an Account? <a href="login.php">Login Now</a></p>
                <input type="submit" value="Register Now" name="submit" class="btn">
            </form>
        </section>
    </div>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
</body>
</html>