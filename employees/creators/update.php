<?php
   include '../../components/connect.php';
   if(isset($_COOKIE['employee_id'])){
      $employee_id = $_COOKIE['employee_id'];
   }
   else{
      $employee_id = '';
      header('location:../../job/login.php');
   }
   if(isset($_POST['submit'])){
      $select_creator = $conn->prepare("SELECT * FROM `employees` WHERE employee_id = ? LIMIT 1");
      $select_creator->execute([$employee_id]);
      $fetch_creator = $select_creator->fetch(PDO::FETCH_ASSOC);
      $prev_pass = $fetch_creator['password'];
      $prev_image = $fetch_creator['image'];
      $name = $_POST['name'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $email = $_POST['email'];
      $email = filter_var($email, FILTER_SANITIZE_STRING);

      if(!empty($name)){
         $update_name = $conn->prepare("UPDATE `employees` SET name = ? WHERE employee_id = ?");
         $update_name->execute([$name, $employee_id]);
         $message[] = 'Username Updated Successfully!';
      }
      if(!empty($email)){
         $select_email = $conn->prepare("SELECT email FROM `employees` WHERE employee_id = ? AND email = ?");
         $select_email->execute([$employee_id, $email]);
         if($select_email->rowCount() > 0){
            $message[] = 'Email Already Taken!';
         }
         else{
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
         $image_folder = '../../components/uploaded_files/employee_images/' . $image;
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
     $old_pass = sha1($_POST['old_pass']);
     $new_pass = sha1($_POST['new_pass']);
     $cpass = sha1($_POST['cpass']);

     if (!empty($_POST['old_pass'])) {
         if ($old_pass != $fetch_creator['password']) {
             $message[] = 'Old Password Not Matched!';
         }
         elseif ($new_pass != $cpass) {
             $message[] = 'Confirm Password Not Matched!';
         }
         elseif (!empty($_POST['new_pass'])) {
             $update_pass = $conn->prepare("UPDATE `employees` SET password = ? WHERE employee_id = ?");
             $update_pass->execute([$new_pass, $employee_id]);
             $message[] = 'Password Updated Successfully!';
         } else {
             $message[] = 'Please Enter A New Password!';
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
   <title>Update Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<?php include 'admin_header.php'; ?>
<section class="form-container" style="min-height: calc(100vh - 19rem);">
   <form class="register" action="" method="post" enctype="multipart/form-data">
      <h3>Update Profile</h3>
      <div class="flex">
         <div class="col">
            <p>Your Name </p>
            <input type="text" name="name" placeholder="<?= $fetch_creator['name']; ?>" maxlength="50"  class="box">
            <p>Your Email </p>
            <input type="email" name="email" placeholder="<?= $fetch_creator['email']; ?>" maxlength="50"  class="box">
         </div>
         <div class="col">
            <p>Old Password :</p>
            <input type="password" name="old_pass" placeholder="Enter Your Old Password" maxlength="20"  class="box">
            <p>New Password :</p>
            <input type="password" name="new_pass" placeholder="Enter Your New Password" maxlength="20"  class="box">
            <p>Confirm Password :</p>
            <input type="password" name="cpass" placeholder="Confirm Your New Password" maxlength="20"  class="box">
         </div>
      </div>
      <p>Update Pic :</p>
      <input type="file" name="image" accept="image/*"  class="box">
      <input type="submit" name="submit" value="Update Now" class="btn">
   </form>
</section>
<?php include '../../components/footer.php'; ?>
<script src="admin_script.js"></script>
</body>
</html>