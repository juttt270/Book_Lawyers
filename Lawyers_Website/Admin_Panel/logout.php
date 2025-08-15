<?php
include_once 'session.php';
$role=$_SESSION['role'];
session_destroy();

// if ($role=="admin") {
    // header('location:login.php?role=admin');
// }
// else{
header('location:../Website/index.php');
// }
?>