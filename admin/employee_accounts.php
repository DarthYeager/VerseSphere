<?php
include '../components/connect.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:admin_login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Employees Accounts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include '../components/admin_header.php' ?>
<section class="accounts">
   <h1 class="heading">Employees Account</h1>
   <div class="box-container">
   <?php
      $select_account = $conn->prepare("SELECT * FROM `employees`");
      $select_account->execute();
      if($select_account->rowCount() > 0){
         while($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)){ 
            $employee_id = $fetch_accounts['employee_id']; 
            $name = $fetch_accounts['name'];
            $email = $fetch_accounts['email'];
            $profession = $fetch_accounts['profession'];
            if (empty($profession)) {
               $profession_display = "Applicant";
            }
            else {
               $profession_display = $profession;
            }
   ?>
   <div class="box">
      <p> Employees id : <span><?= $employee_id; ?></span> </p>
      <p> Name : <span><?= $name; ?></span> </p>
      <p> Email : <span><?= $email; ?></span> </p>
      <p> Profession : <span><?= $profession_display; ?></span> </p>
      <a href="employee_accounts.php?delete=<?= $employee_id; ?>" onclick="return confirm('Delete this employee?');" class="delete-btn">Delete Employee</a>
   </div>
   <?php
         }
      } else {
         echo '<p class="empty">No Accounts Available</p>';
      }
   ?>
   </div>
</section>
<script src="admin_script.js"></script>
</body>
</html>