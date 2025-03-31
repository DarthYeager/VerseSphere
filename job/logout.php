<?php
include 'components/connect.php';
session_start();
session_unset();
session_destroy();
setcookie('employee_id', '', time() - 3600, '/');
header('location: index.php');
exit();
?>