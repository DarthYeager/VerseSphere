<?php
include '../../../components/connect.php';
session_start();
session_unset();
session_destroy();
setcookie('admin_id', '', time() - 3600, '/');
header('location:../../admin_login.php');
exit();
?>