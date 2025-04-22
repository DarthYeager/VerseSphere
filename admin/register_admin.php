<?php
   include '../components/connect.php';
   session_start();
   $admin_id = $_SESSION['admin_id'];
   if(!isset($admin_id)){
      header('location:admin_login.php');
   };
   if(isset($_POST['submit'])){
      $admin_id = unique_id();
      $name = $_POST['name'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $pass = sha1($_POST['pass']);
      $pass = filter_var($pass, FILTER_SANITIZE_STRING);
      $cpass = sha1($_POST['cpass']);
      $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);
      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = '../uploaded_files/admin_images/';
      $image_path = $image_folder . $image;
      if (!empty($image)) {
         if (!file_exists($image_path)) {
            move_uploaded_file($image_tmp_name, $image_path);
         }
      }
      else {
         $image = '';
      }
      $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
      $select_admin->execute([$name]);
      if($select_admin->rowCount() > 0){
         $message[] = 'Admin Already Exists!';
      }
      else{
         if($pass != $cpass){
            $message[] = 'Confirm passowrd not matched!';
         }
         else{
            $insert_admin = $conn->prepare("INSERT INTO `admin`(admin_id, name, password, image) VALUES(?,?,?,?)");
            $insert_admin->execute([$admin_id, $name, $cpass, $image]);
            $message[] = 'New admin registered!';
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
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include '../components/admin_header.php' ?>

<section class="form-container">
   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Register New</h3>
      <input type="text" name="name" maxlength="20" required placeholder="Enter your Username" class="box">
      <input type="password" name="pass" maxlength="20" required placeholder="Enter your Password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="cpass" maxlength="20" required placeholder="Confirm your Password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <p>Select Profile Pic <span>*</span></p>
      <input type="file" name="image" accept="image/*" required class="box">
      <input type="submit" value="register now" name="submit" class="btn">
   </form>

</section>
<script src="admin_script.js"></script>
</body>
</html>