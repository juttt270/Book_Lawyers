  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
     .sidebar {
      height: 100vh;
      background-color: #343a40;
      color: #fff;
      padding-top: 1rem;
      position: fixed;
      width: 250px;
    }
    .sidebar a {
      color: #ddd;
      padding: 10px 20px;
      display: block;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      color: #fff;
    }
  </style>
 <div class="sidebar">
    <h4 class="text-center text-white mb-4">Lawyer Panel</h4>
    <a href="index.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="appointments.php"><i class="fas fa-calendar-alt me-2"></i> My Appointments</a>
    <a href="accepted.php"><i class="fas fa-check-circle me-2"></i> Accepted</a>
    <a href="rejected.php"><i class="fas fa-times-circle me-2"></i> Rejected</a>
    <a href="edit_profile.php"><i class="fas fa-user me-2"></i> My Profile</a>
    <a href="change_password.php"><i class="fas fa-lock me-2"></i> Change Password</a>
    <a href="../Admin_Panel/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
  </div>