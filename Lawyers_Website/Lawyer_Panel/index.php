<?php
include_once "../Admin_Panel/code.php";
if (!isset($_SESSION['l_id'])) {
  header("Location: ../Admin_Panel/login.php"); // redirect to login if not logged in
  exit();
}
$lawyer_id = $_SESSION['l_id']; // assuming user is logged in

// Fetch stats
$totalAppointments = mysqli_query($connection, "SELECT COUNT(*) as total FROM appointment_booking WHERE law_id = $lawyer_id");
$totalAppointments = mysqli_fetch_assoc($totalAppointments)['total'];

$upcomingMeetings = mysqli_query($connection, "SELECT COUNT(*) as total FROM appointment_booking WHERE law_id = $lawyer_id AND date >= CURDATE() AND status='Accepted'");
$upcomingMeetings = mysqli_fetch_assoc($upcomingMeetings)['total'];

$pendingRequests = mysqli_query($connection, "SELECT COUNT(*) as total FROM appointment_booking WHERE law_id = $lawyer_id AND status='Pending'");
$pendingRequests = mysqli_fetch_assoc($pendingRequests)['total'];
// $caseFiles = $connection->query("SELECT COUNT(*) as total FROM case_files WHERE lawyer_id = $lawyer_id")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Lawyer Dashboard</title>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f5f5;
    }

    .content {
      margin-left: 250px;
      padding: 20px;
    }

    .card {
      border-radius: 10px;
    }

    footer {
      text-align: center;
      margin-top: 30px;
      color: #666;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .content {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  <?php
  include_once "sidebar.php";
  ?>
  <div class="content">
    <nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded">
      <div class="container-fluid">
        <span class="navbar-brand mb-0 h4">Dashboard</span>
        <span class="text-muted">Welcome, <?php echo $_SESSION['lawyer_name'] ?></span>
      </div>
    </nav>

    <div class="row g-3">
      <div class="col-md-3">
        <a style="text-decoration:none;" href="appointments.php">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5 class="card-title">Total Appointments</h5>
              <p class="card-text fs-4"><?php echo $totalAppointments ?></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a style="text-decoration:none;" href="accepted.php">
          <div class="card text-white bg-success">
            <div class="card-body">
              <h5 class="card-title">Upcoming Meetings</h5>
              <p class="card-text fs-4"><?php echo $upcomingMeetings ?></p>
            </div>
          </div>
        </a>

      </div>
      <div class="col-md-3">
        <a style="text-decoration:none;" href="appointments.php?status=Pending">
          <div class="card text-white bg-warning">
            <div class="card-body">
              <h5 class="card-title">Pending Requests</h5>
              <p class="card-text fs-4"><?php echo $pendingRequests ?></p>
            </div>
          </div>
        </a>
      </div>
    </div>

    <!-- Appointments Table -->
    <div class="card mt-4">
      <div class="card-header bg-dark text-white">Upcoming Appointments</div>
      <div class="card-body table-responsive">
        <table class="table table-bordered">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($connection, "SELECT * FROM appointment_booking WHERE law_id = $lawyer_id ORDER BY date ASC LIMIT 5");
            $i = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['client_name']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['time']}</td>
                    <td>  
                   <span class='badge bg-" . ($row['status'] == 'Accepted' ? 'success' : ($row['status'] == 'Pending' ? 'warning' : 'danger')) . "'>" . $row['status'] . "</span>
                    </td>
                  </tr>";
              $i++;

            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php
    include_once "footer.php";
    ?>
  </div>
</body>

</html>