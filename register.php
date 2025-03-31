<?php
   include 'components/connect.php';
   session_start();
   if (isset($_SESSION['user_id'])) {
      $user_id = $_SESSION['user_id'];
   }
   else {
      $user_id = '';
   }
   if (isset($_POST['submit'])) {
      $user_id = unique_id();
      $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
      $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
      $pass = sha1($_POST['pass']);
      $pass = filter_var($pass, FILTER_SANITIZE_STRING);
      $cpass = sha1($_POST['cpass']);
      $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = 'uploaded_files/user_images/';
      $image_path = $image_folder . $image;

      if (!empty($image)) {
         if (!file_exists($image_path)) {
            move_uploaded_file($image_tmp_name, $image_path);
         }
      }
      else {
         $image = '';
      }

      $verify_email = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
      $verify_email->execute([$email]);
      if ($verify_email->rowCount() > 0) {
         $message[] = 'Email already taken!';
      }
      else {
         if ($pass != $cpass) {
            $message[] = 'Confirm password does not match!';
         }
         else {
            $insert_user = $conn->prepare("INSERT INTO `users`(user_id, name, email, password, image) VALUES(?,?,?,?,?)");
            $insert_user->execute([$user_id, $name, $email, $pass, $image]);
            $success_msg[] = 'Registered successfully!';
            $verify_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ? LIMIT 1");
            $verify_user->execute([$email, $pass]);
            $row = $verify_user->fetch(PDO::FETCH_ASSOC);
            if ($verify_user->rowCount() > 0) {
               setcookie('user_id', $row['user_id'], time() + 60 * 60 * 24 * 30, '/');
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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <section class="form-container">
      <form class="register" action="" method="post" enctype="multipart/form-data">
         <h3>Create Account</h3>
         <div class="flex">
            <div class="col">
               <p>Your Name <span>*</span></p>
               <input type="text" name="name" placeholder="Enter Your Name" maxlength="50" required class="box">
               <p>Your Email <span>*</span></p>
               <input type="email" name="email" placeholder="Enter Your Email" maxlength="50" required class="box">
            </div>
            <div class="col">
               <p>Your Password <span>*</span></p>
               <input type="password" name="pass" placeholder="Enter Your Password" maxlength="20" required class="box">
               <p>Confirm Password <span>*</span></p>
               <input type="password" name="cpass" placeholder="Confirm Your Password" maxlength="20" required class="box">
            </div>
         </div>
         <p>Select Profile Pic <span>*</span></p>
         <input type="file" name="image" accept="image/*" required class="box">
         <p class="link">Already Have An Account? <a href="login.php">Login Now</a></p>
         <input type="submit" name="submit" value="Register Now" class="btn">
      </form>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</body>
</html>