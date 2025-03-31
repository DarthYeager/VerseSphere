<?php
   include 'components/connect.php';
   session_start();
   if (isset($_SESSION['user_id'])) {
      $user_id = $_SESSION['user_id'];
      if (!isset($_COOKIE['user_id']) || $_COOKIE['user_id'] !== $user_id) {
         setcookie('user_id', $user_id, time() + (86400 * 30), "/");
      }
   }
   elseif (isset($_COOKIE['user_id'])) {
      $user_id = $_COOKIE['user_id'];
      $_SESSION['user_id'] = $user_id;
   }
   else {
      $user_id = '';
   }
   if (isset($_SESSION['admin_id'])) {
      $admin_id = $_SESSION['admin_id'];
      if (!isset($_COOKIE['admin_id']) || $_COOKIE['admin_id'] !== $admin_id) {
         setcookie('admin_id', $admin_id, time() + (86400 * 30), "/");
      }
   }
   elseif (isset($_COOKIE['admin_id'])) {
      $admin_id = $_COOKIE['admin_id'];
      $_SESSION['admin_id'] = $admin_id;
   }
   else {
      $admin_id = '';
   }
   if (isset($_SESSION['employee_id'])) {
      $employee_id = $_SESSION['employee_id'];
      if (!isset($_COOKIE['employee_id']) || $_COOKIE['employee_id'] !== $employee_id) {
         setcookie('employee_id', $employee_id, time() + (86400 * 30), "/");
      }
   }
   elseif (isset($_COOKIE['employee_id'])) {
      $employee_id = $_COOKIE['employee_id'];
      $_SESSION['employee_id'] = $employee_id;
   }
   else {
      $employee_id = '';
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Identification</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<header class="header">
   <section class="flex">
      <a class="logo">VerseSphere</a>
   </section>
</header>
<body style="padding-left: 0 !important;">
   <section class="form-container">
      <form>
        <div class="box">
               <h3>Your Identity!?</h3>
               <div class="flex-btn">
                  <a href="admin\admin_login.php" class="option-btn">Admin</a>
                  <a href="job/index.php" class="option-btn">Employee</a>
                  <a href="login.php" class="option-btn">User</a>
               </div>
        </div>
      </form>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="main.js"></script>
</body>
</html>