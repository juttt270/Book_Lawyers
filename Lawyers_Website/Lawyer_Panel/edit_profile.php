<?php
include_once "../Admin_panel/code.php";

// Check if lawyer is logged in
if (!isset($_SESSION['l_id'])) {
    header("Location: ../Admin_panel/login.php");
    exit();
}

$lawyer_id = $_SESSION['l_id'];

if (isset($_POST['update_profile'])) {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $degree = $_POST['degree'];
    $practice_length = $_POST['practice_length'];
    $cases_handled = $_POST['cases_handled'];
    $address = $_POST['address'];

    $sql = "UPDATE lawyer SET 
        first_name = '$fname',
        last_name = '$lname',
        email = '$email',
        contact_Number = '$phone',
        speciality = '$specialization',
        degree = '$degree',
        practise_Length = '$practice_length',
        case_handle = '$cases_handled',
        full_address = '$address'
        WHERE lawyer_id = $lawyer_id";

    if ($connection->query($sql)) {
        $message = "Profile updated successfully!";
    } else {
        $error = "Error updating profile: " . $connection->error;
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
      <span class="text-muted">Welcome, <?php echo $_SESSION['lawyer_name']; ?></span>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="mb-4">Edit Profile</h2>

    <?php if (isset($message)) { echo '<div class="alert alert-success">'.$message.'</div>'; } ?>
    <?php if (isset($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="fname" class="form-label">First Name</label>
        <input type="text" name="firstname" value="<?php echo $data['first_name']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="lname" class="form-label">Last Name</label>
        <input type="text" name="lastname" value="<?php echo $data['last_name']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" value="<?php echo $data['email']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="text" name="phone" value="<?php echo $data['contact_Number']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="specialization" class="form-label">Specialization</label>
        <select name="specialization" class="form-control" required>
          <option value="">Select Specialization</option>
          <option value="Criminal Law" <?php if($data['speciality'] == 'Criminal Law') echo 'selected'; ?>>Criminal Law</option>
          <option value="Family Law" <?php if($data['speciality'] == 'Family Law') echo 'selected'; ?>>Family Law</option>
          <option value="Corporate Law" <?php if($data['speciality'] == 'Corporate Law') echo 'selected'; ?>>Corporate Law</option>
          <option value="Civil Law" <?php if($data['speciality'] == 'Civil Law') echo 'selected'; ?>>Civil Law</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="degree" class="form-label">Degree</label>
        <select name="degree" class="form-control" required>
          <option value="">Select Degree</option>
          <option value="LLB" <?php if($data['degree'] == 'LLB') echo 'selected'; ?>>LLB</option>
          <option value="LLM" <?php if($data['degree'] == 'LLM') echo 'selected'; ?>>LLM</option>
          <option value="JD" <?php if($data['degree'] == 'JD') echo 'selected'; ?>>JD</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="practice_length" class="form-label">Practice Length</label>
        <select name="practice_length" class="form-control" required>
          <option value="">Select Practice Length</option>
          <option value="1" <?php if($data['practise_Length'] == '1') echo 'selected'; ?>>1 Year</option>
          <option value="2" <?php if($data['practise_Length'] == '2') echo 'selected'; ?>>2 Years</option>
          <option value="3" <?php if($data['practise_Length'] == '3') echo 'selected'; ?>>3 Years</option>
          <option value="5" <?php if($data['practise_Length'] == '5') echo 'selected'; ?>>5+ Years</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="cases_handled" class="form-label">Cases Handled</label>
        <select name="cases_handled" class="form-control" required>
          <option value="">Select Approximate Number</option>
          <option value="10" <?php if($data['case_handle'] == '10') echo 'selected'; ?>>Less than 10</option>
          <option value="50" <?php if($data['case_handle'] == '50') echo 'selected'; ?>>10–50</option>
          <option value="100" <?php if($data['case_handle'] == '100') echo 'selected'; ?>>50–100</option>
          <option value="200" <?php if($data['case_handle'] == '200') echo 'selected'; ?>>100–200</option>
          <option value="500" <?php if($data['case_handle'] == '500') echo 'selected'; ?>>200+</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="address" class="form-label">Full Address</label>
        <textarea name="address" class="form-control" rows="3" required><?php echo $data['full_address']; ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Profile Picture</label>
        <input type="file" name="profile_pic" class="form-control">
      </div>

      <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
      <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
    </form>
  </div>
  <?php include_once 'footer.php'; ?>
</div>

</body>
</html>
