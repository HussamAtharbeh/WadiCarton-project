<?php
session_start();

include('connection.php');
session_unset();
session_destroy();
setcookie('email', '',time() - (100000), '/');
header('location:login.php');
die();
?>