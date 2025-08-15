<?php
include_once("../Admin_Panel/code.php");
?>
<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="manifest" href="site.webmanifest">
		<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

		<!-- CSS here -->
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
            <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
            <link rel="stylesheet" href="assets/css/slicknav.css">
            <link rel="stylesheet" href="assets/css/animate.min.css">
            <link rel="stylesheet" href="assets/css/magnific-popup.css">
            <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
            <link rel="stylesheet" href="assets/css/themify-icons.css">
            <link rel="stylesheet" href="assets/css/flaticon.css">
            <link rel="stylesheet" href="assets/css/slick.css">
            <link rel="stylesheet" href="assets/css/nice-select.css">
            <link rel="stylesheet" href="assets/css/style.css">
            <!-- <link rel="stylesheet" href="assets/css/styles.css"> -->
            <link rel="stylesheet" href="assets/css/responsive.css">
            <link rel="stylesheet" href="assets/css/styles.css">
   </head>
   <body>
 <?php
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    // $result = mysqli_query($connection, "SELECT name FROM user WHERE id = '$user_id'");
    // $user = mysqli_fetch_assoc($result);
    $username=$_SESSION['user_name'];
    $username = $username ? $username : "User";
}
?>
<header>
    <!-- Header Start -->
    <div class="header-area header-sticky">
        <div class="container-fluid">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-xl-2 col-lg-1 col-md-1">
                    <div class="logo">
                        <a href="index.php"><img src="assets/img/logo/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-8 col-md-6">
                    <!-- Main-menu -->
                    <div class="main-menu f-right d-none d-lg-block">
                        <nav>
                            <ul id="navigation">  
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.php">About</a></li>
                                <li><a href="lawyers.php">Lawyers</a></li>
                                <li><a href="service.php">Services</a></li>
                                <li class="nav-item dropdown" style="z-index:2000 !important;">
                                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                           Register
                                        </a>
                                        <ul class="dropdown-menu bg-dark"style="z-index:2000 !important;">
                                            <li><a class="dropdown-item p-2" href="../Admin_Panel/user_register.php">Register as User</a></li>
                                            <li><a class="dropdown-item p-2" href="../lawyer_Panel/lawyer_register.php">Register as Lawyer</a></li>
                                        </ul>
                                    </li>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <li class="nav-item dropdown" style="z-index:2000 !important;">
                                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                            <i class="fa fa-user"></i> <?php echo htmlspecialchars($username); ?>
                                        </a>
                                        <ul class="dropdown-menu text-center bg-dark" style="padding:0 !important;">
                                            <li><a class="dropdown-item p-2" href="user_profile.php">My Profile</a></li>
                                            <br>
                                            <li><a class="dropdown-item p-2" href="../Admin_Panel/logout.php">Logout</a></li>
                                        </ul>
                                    </li>
                                <?php else: ?>
                                    <li><a href="../Admin_Panel/login.php">Login</a></li>
                                    <!-- <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                            Register
                                        </a>
                                        <ul class="dropdown-menu bg-dark">
                                            <li><a class="dropdown-item p-2" href="../Lawyer_Panel/lawyer_register.php">Register as Lawyer</a></li>
                                            <li><a class="dropdown-item p-2" href="../Admin_Panel/user_register.php">Register as User</a></li>
                                        </ul>
                                    </li> -->
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                </div>             
                <div class="col-xl-2 col-lg-3 col-md-3">
                    <!-- Header-btn -->
                    <div class="header-btn d-none d-lg-block f-right">
                        <a href="contact.php" class="btn header-btn">Contact US</a>
                    </div>
                </div>
                <!-- Mobile Menu -->
                <div class="col-12">
                    <div class="mobile_menu d-block d-lg-none"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
</header>