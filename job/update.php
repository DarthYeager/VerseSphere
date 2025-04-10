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
    $message = [];
    if (isset($_POST['submit'])) {
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        if (!empty($name)) {
            $update_name = $conn->prepare("UPDATE `employees` SET name = ? WHERE employee_id = ?");
            $update_name->execute([$name, $employee_id]);
            $message[] = 'Name Updated Successfully!';
        }
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        if (!empty($email)) {
            $select_email = $conn->prepare("SELECT email FROM `employees` WHERE email = ? AND employee_id != ?");
            $select_email->execute([$email, $employee_id]);
            if ($select_email->rowCount() > 0) {
                $message[] = 'Email Already Taken!';
            }
            else {
                $update_email = $conn->prepare("UPDATE `employees` SET email = ? WHERE employee_id = ?");
                $update_email->execute([$email, $employee_id]);
                $message[] = 'Email Updated Successfully!';
            }
        }
        if (!empty($_FILES['image']['name'])) {
            $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
            $ext = pathinfo($image, PATHINFO_EXTENSION);
            $image_size = $_FILES['image']['size'];
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = '../uploaded_files/employee_images/' . $image;
            if ($image_size > 2000000) {
                $message[] = 'Image size too large!';
            }
            else {
                if (!file_exists($image_folder)) {
                    move_uploaded_file($image_tmp_name, $image_folder);
                    $update_image = $conn->prepare("UPDATE `employees` SET image = ? WHERE employee_id = ?");
                    $update_image->execute([$image, $employee_id]);
                    $message[] = 'Image updated successfully!';
                }
                else {
                    $message[] = 'Image already exists, not uploaded again!';
                }
            }
        } 
        $old_pass = isset($_POST['old_pass']) ? sha1($_POST['old_pass']) : '';
        $new_pass = isset($_POST['new_pass']) ? sha1($_POST['new_pass']) : '';
        $cpass = isset($_POST['cpass']) ? sha1($_POST['cpass']) : '';
        if (!empty($_POST['old_pass'])) {
            if ($old_pass != $employee['password']) {
                $message[] = 'Old Password Not Matched!';
            }
            elseif ($new_pass != $cpass) {
                $message[] = 'Confirm Password Not Matched!';
            }
            elseif (!empty($_POST['new_pass'])) {
                $update_pass = $conn->prepare("UPDATE `employees` SET password = ? WHERE employee_id = ?");
                $update_pass->execute([$new_pass, $employee_id]);
                $message[] = 'Password Updated Successfully!';
            }
            else {
                $message[] = 'Please Enter A New Password!';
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
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <section class="form-container" style="min-height: calc(100vh - 19rem);">
        <form action="" method="post" enctype="multipart/form-data">
            <h3>Update Profile</h3>
            <div class="flex">
                <div class="col">
                    <p>Your name</p>
                    <input type="text" name="name" placeholder="<?= isset($employee['name']) ? htmlspecialchars($employee['name']) : ''; ?>" maxlength="100" class="box">
                    <p>Your email</p>
                    <input type="email" name="email" placeholder="<?= isset($employee['email']) ? htmlspecialchars($employee['email']) : ''; ?>" maxlength="100" class="box">
                    <p>Update Pic</p>
                    <input type="file" name="image" accept="image/*" class="box">
                </div>
                <div class="col">
                    <input type="password" name="old_pass" placeholder="Enter Your Old Password" maxlength="50" class="box">
                    <input type="password" name="new_pass" placeholder="Enter Your New Password" maxlength="50" class="box">
                    <input type="password" name="cpass" placeholder="Confirm Your New Password" maxlength="50" class="box">
                </div>
            </div>
            <input type="submit" name="submit" value="Update Profile" class="btn">
        </form>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>