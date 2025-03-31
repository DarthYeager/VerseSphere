<?php
   include 'components/connect.php';
   session_start();
   if(isset($_SESSION['user_id'])){
      setcookie('user_id', $user_id, time() + (86400 * 30), "/");
      $user_id = $_SESSION['user_id'];
   }
   else{
      $user_id = '';
   }
   if(isset($_POST['submit'])){
      $email = $_POST['email'];
      $email = filter_var($email, FILTER_SANITIZE_STRING);
      $pass = sha1($_POST['pass']);
      $pass = filter_var($pass, FILTER_SANITIZE_STRING);
      $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
      $select_user->execute([$email, $pass]);
      $row = $select_user->fetch(PDO::FETCH_ASSOC);
      if($select_user->rowCount() > 0){
         $_SESSION['user_id'] = $row['user_id'];
         header('location:home.php');
      }
      else{
         $message[] = 'Incorrect username or password!';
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
   <title>Login</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <section class="form-container">
      <form class="login" action="" method="post" enctype="multipart/form-data">
         <h3>Login Now</h3>
         <input type="email" name="email" required placeholder="Enter your Email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="pass" required placeholder="Enter your Password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="submit" value="login now" name="submit" class="btn">
         <p>Don't have an Account? <a href="register.php">Register Now</a></p>
      </form>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="main.js"></script>
</body>
</html>