<?php
include '../../components/connect.php';
if (isset($_POST['submit'])) {
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ? AND password = ? LIMIT 1");
   $select_admin->execute([$email, $pass]);
   $row = $select_admin->fetch(PDO::FETCH_ASSOC);
   if ($select_admin->rowCount() > 0) {
      setcookie('admin_id', $row['admin_id'], time() + 60 * 60 * 24 * 30, '/');
      header('location:dashboard.php');
   } else {
      $message[] = 'Incorrect Email Or Password!';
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
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body style="padding-left: 0;">
   <?php
   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message form">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>
   <section class="form-container">
      <form action="" method="post" enctype="multipart/form-data" class="login">
         <h3>Welcome Back!</h3>
         <p>Your Email <span>*</span></p>
         <input type="email" name="email" placeholder="Enter Your Email" maxlength="20" required class="box">
         <p>Your Password <span>*</span></p>
         <input type="password" name="pass" placeholder="Enter Your Password" maxlength="20" required class="box">
         <p class="link">Don't Have An Account? <a href="register.php">Register New</a></p>
         <input type="submit" name="submit" value="login now" class="btn">
      </form>
   </section>
   <script>
      let darkMode = localStorage.getItem('dark-mode');
      let body = document.body;
      const enabelDarkMode = () => {
         body.classList.add('dark');
         localStorage.setItem('dark-mode', 'enabled');
      }
      const disableDarkMode = () => {
         body.classList.remove('dark');
         localStorage.setItem('dark-mode', 'disabled');
      }
      if (darkMode === 'enabled') {
         enabelDarkMode();
      } else {
         disableDarkMode();
      }
   </script>
</body>
</html>