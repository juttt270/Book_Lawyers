<?php
include_once('code.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Profile</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    

    .profile-card {
      max-width: 600px;
      margin:20px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      text-align: center;
    }

    .avatar-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 4px solid #4e73df;
      object-fit: cover;
      margin-bottom: 15px;
    }

    .email {
      color: #6c757d;
      font-size: 14px;
    }

    .name {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .section-title {
      color: #4e73df;
      font-size: 15px;
      font-weight: 600;
      text-transform: uppercase;
      margin-top: 30px;
    }

    .info {
      text-align: left;
      margin-top: 15px;
    }

    .info p {
      margin: 6px 0;
      color: #495057;
    }
  </style>
</head>
<body>
    <?php
include_once('code.php');
$query_profile = "SELECT * FROM user WHERE role = 'admin'";
$run_profile = mysqli_query($connection, $query_profile);
$row = mysqli_fetch_array($run_profile);
?>


<div class="profile-card" style="margin-top:80px;">
    <h1>My Profile</h1>
  <img class="avatar-img" src="images/user/myimag.png.jpg" alt="Profile Image">
  <div class="email"><?php echo $row['email']; ?></div>
  <div class="name"><?php echo $_SESSION['adminname'] ?></div>

  <div class="section-title">Personal Information</div>
  <div class="info">
    <p>Age: 20</p>
    <p>Role: Admin (Since 2025)</p>
  </div>

  <div class="section-title">Address & Location</div>
  <div class="info">
    <p>Address: <?php echo $row['address']; ?></p>
    <p>City: <?php echo $row['city']; ?></p>
    <p>Country: Pakistan</p>
  </div>
</div>

</body>
</html>
