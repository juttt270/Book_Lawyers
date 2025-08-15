<?php
include_once "../Admin_Panel/code.php";

if (!isset($_SESSION['l_id'])) {
    header("Location: ../Admin_Panel/login.php");
    exit();
}

$lawyer_id = $_SESSION['l_id'];

// Fetch only accepted appointments
$result = mysqli_query($connection, "SELECT * FROM appointment_booking WHERE law_id = $lawyer_id AND status = 'Accepted' ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Accepted Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .content {
      margin-left: 250px;
      padding: 20px;
    }
    @media (max-width: 768px) {
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>
<?php include_once "sidebar.php"; ?>

<div class="content text-center">
  <div class="container-fluid">
    <h3 class="mb-4">✅ Accepted Appointments</h3>
    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Client Name</th>
              <th>Email</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                <td>{$i}</td>
                <td>{$row['client_name']}</td>
                <td>{$row['client_email']}</td>
                <td>{$row['date']}</td>
                <td>{$row['time']}</td>
                <td><span class='badge bg-success'>Accepted</span></td>
              </tr>";
              $i++;
            }

            if ($i == 1) {
              echo "<tr><td colspan='6' class='text-center text-muted'>No accepted appointments found.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
</div>
<?php include_once "footer.php"; ?>
</div>
</body>
</html>
