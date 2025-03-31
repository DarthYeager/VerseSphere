<?php
   $db_name = 'mysql:host=localhost;dbname=versesphere_db';
   $user_name = 'root';
   $user_password = '';
   try {
      $conn = new PDO($db_name, $user_name, $user_password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   }
   catch (PDOException $e) {
      die("Connection failed: " . $e->getMessage());
   }
   if (!function_exists('unique_id')) {
      function unique_id() {
         $str = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
         $rand = array();
         $length = strlen($str) - 1;
         for ($i = 0; $i < 20; $i++) {
            $n = mt_rand(0, $length);
            $rand[] = $str[$n];
         }
         return implode($rand);
      }
   }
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