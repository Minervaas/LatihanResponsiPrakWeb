<?php
include 'koneksi.php';
$_SESSION = array();
session_destroy();
header("location: login.php?status=logout_sukses"); 
exit;
?>