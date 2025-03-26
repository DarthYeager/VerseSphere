<?php
   include 'components/connect.php';
   session_start();
   if(isset($_SESSION['user_id'])){
      $user_id = $_SESSION['user_id'];
   }
   else{
      $user_id = '';
   }
   if(isset($_POST['submit'])){
      $id = unique_id();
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
      $rename = unique_id().'.'.$ext;
      $image_size = $_FILES['image']['size'];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = 'uploaded_files/'.$rename;

      if(!empty($image)){
         if($image_size > 2000000){
            $message[] = 'Image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folder);
         }
      }
      else{
         $rename = '';
      }

      $verify_email = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
      $verify_email->execute([$email]);
      if($verify_email->rowCount() > 0){
         $message[] = 'Email already taken!';
      }
      else{
         if($pass != $cpass){
            $message[] = 'Confirm passowrd not matched!';
         }
         else{
            $insert_user = $conn->prepare("INSERT INTO `users`(user_id, name, email, password, image) VALUES(?,?,?,?,?)");
            $insert_user->execute([$id, $name, $email, $pass, $rename]);
            move_uploaded_file($image_tmp_name, $image_folder);
            $success_msg[] = 'Registered successfully!';
            $verify_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ? LIMIT 1");
            $verify_user->execute([$email, $pass]);
            $row = $verify_user->fetch(PDO::FETCH_ASSOC);
            if($verify_user->rowCount() > 0){
               setcookie('user_id', $row['user_id'], time() + 60*60*24*30, '/');
               header('location:login.php');
            }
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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>  
<section class="form-container">
   <form class="register" action="" method="post" enctype="multipart/form-data">
      <h3>Create Account</h3>
      <input type="text" name="name" required maxlength="50" placeholder="Enter your Name" class="box">
      <input type="email" name="email" required maxlength="50" placeholder="Enter your Email" class="box">
      <input type="password" name="pass" required maxlength="50" placeholder="Enter your Password" class="box">
      <input type="password" name="cpass" required maxlength="50" placeholder="Confirm your Password" class="box">
      <p class="placeholder">Profile pic</p>
      <input type="file" name="image" class="box" accept="image/*" required class="box">
      <p class="link">Already have an account? <a href="login.php">Login Now</a></p>
      <input type="submit" value="Register Now" name="submit" class="btn">
   </form>
</section>
<?php include 'components/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>