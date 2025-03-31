<?php
   include '../components/connect.php';
   session_start();
   if (!isset($_SESSION['admin_id'])) {
      header('location:admin_login.php');
      exit();
   }
   $admin_id = $_SESSION['admin_id'];
   $message = [];
   if (isset($_POST['submit'])) {
      $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
      $old_pass = sha1($_POST['old_pass']);
      $new_pass = sha1($_POST['new_pass']);
      $confirm_pass = sha1($_POST['confirm_pass']);
      if (!empty($name)) {
         $select_name = $conn->prepare("SELECT * FROM `admin` WHERE name = ? AND admin_id != ?");
         $select_name->execute([$name, $admin_id]);
         if ($select_name->rowCount() > 0) {
            $message[] = 'Admin name already taken!';
         }
         else {
            $update_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE admin_id = ?");
            $update_name->execute([$name, $admin_id]);
            $message[] = 'Name updated successfully!';
         }
      }
      $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE admin_id = ?");
      $select_admin->execute([$admin_id]);
      $fetch_admin = $select_admin->fetch(PDO::FETCH_ASSOC);
      if (!empty($_FILES['image']['name'])) {
         $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
         $image_tmp_name = $_FILES['image']['tmp_name'];
         $image_size = $_FILES['image']['size'];
         $image_folder = '../uploaded_files/admin_images/' . $image;
         if ($image_size > 2000000) {
            $message[] = 'Image size too large!';
         }
         else {
            if ($fetch_admin['image'] != $image) {
               move_uploaded_file($image_tmp_name, $image_folder);
               $update_image = $conn->prepare("UPDATE `admin` SET image = ? WHERE admin_id = ?");
               $update_image->execute([$image, $admin_id]);
               $message[] = 'Profile picture updated successfully!';
            }
            else {
               $message[] = 'Same image is already set!';
            }
         }
      }
      $empty_pass = sha1('');
      if (!empty($_POST['old_pass'])) {
         if ($old_pass !== $fetch_admin['password']) {
            $message[] = 'Old password not matched!';
         }
         elseif ($new_pass !== $confirm_pass) {
            $message[] = 'Confirm password not matched!';
         }
         elseif ($new_pass === $empty_pass) {
            $message[] = 'Please enter a new password!';
         }
         else {
            $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE admin_id = ?");
            $update_pass->execute([$confirm_pass, $admin_id]);
            $message[] = 'Password updated successfully!';
         }
      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile Update</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include '../components/admin_header.php'; ?>
   <section class="form-container">
      <form action="" method="POST" enctype="multipart/form-data">
         <h3>Update Profile</h3>
         <?php if (!empty($message) && is_array($message)) : ?>
            <?php foreach ($message as $msg) : ?>
               <div class="message">
                  <span><?= htmlspecialchars($msg); ?></span>
                  <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
               </div>
            <?php endforeach; ?>
         <?php endif; ?>
         <input type="text" name="name" maxlength="20" class="box" oninput="this.value = this.value.replace(/\s/g, '')" placeholder="<?= htmlspecialchars($fetch_admin['name']); ?>">
         <p>Update Profile Pic</p>
         <input type="file" name="image" accept="image/*" class="box">
         <input type="password" name="old_pass" maxlength="20" placeholder="Enter your old password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="new_pass" maxlength="20" placeholder="Enter your new password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="confirm_pass" maxlength="20" placeholder="Confirm your new password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="submit" value="Update Now" name="submit" class="btn">
      </form>
   </section>
   <script src="admin_script.js"></script>
</body>
</html>