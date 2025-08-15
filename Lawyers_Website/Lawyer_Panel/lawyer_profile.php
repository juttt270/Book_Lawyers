<?php
include_once "../Admin_panel/code.php";

// Check if lawyer is logged in
if (!isset($_SESSION['l_id'])) {
    header("Location: ../Admin_panel/login.php");
    exit();
}

$lawyer_id = $_SESSION['l_id'];

// Handle form submission
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];

    $sql = "UPDATE lawyer SET 
                name = '$name',
                email = '$email',
                phone = '$phone',
                specialization = '$specialization'
            WHERE lawyer_id = $lawyer_id";

    if ($conn->query($sql)) {
        $message = "Profile updated successfully!";
    } else {
        $error = "Error updating profile: " . $conn->error;
    }
}

// Fetch current profile data
$data = $connection->query("SELECT * FROM lawyer WHERE lawyer_id = $lawyer_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include_once "sidebar.php"; ?>

    <div style="margin-left: 250px;">
         <nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded">
      <div class="container-fluid">
        <span class="navbar-brand mb-0 h4">Lawyer Profile</span>
        <span class="text-muted">Welcome, <?php echo $_SESSION['lawyer_name'] ?></span>
      </div>
    </nav>
    <div class="container mt-5">
  <h2 class="mb-4">Edit Profile</h2>

  <?php if (isset($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
  <?php endif; ?>
  
  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" value="<?php echo $_SESSION['lawyer_name'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
       <input type="text" name="phone" value="<?php echo $data['contact_Number'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="specialization" class="form-label">Specialization</label>
      <input type="text" name="specialization" value="<?php echo $data['speciality'] ?>" class="form-control" required>
    </div>

    <!-- Optional profile picture update -->
    
    <div class="mb-3">
      <label class="form-label">Profile Picture</label>
      <input type="file" name="profile_pic" class="form-control">
    </div>
   

    <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
    <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
  </form>
</div>
</div>
</body>
</html>