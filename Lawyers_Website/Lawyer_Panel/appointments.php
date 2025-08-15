<?php
include_once "../Admin_Panel/code.php";
include_once 'email-send/src/send_mail.php';

if (!isset($_SESSION['l_id'])) {
    header("Location: ../Admin_Panel/login.php");
    exit();
}

$lawyer_id = $_SESSION['l_id'];

// ✅ Handle status update and send email
if (isset($_GET['id']) && isset($_GET['status'])) {
    $booking_id = intval($_GET['id']);
    $new_status = $_GET['status'];

    mysqli_query($connection, "UPDATE appointment_booking SET status='$new_status' WHERE booking_id=$booking_id AND law_id=$lawyer_id");

    $result_email = mysqli_query($connection, "SELECT client_email, client_name FROM appointment_booking WHERE booking_id=$booking_id");
    $client = mysqli_fetch_assoc($result_email);

    $email = $client['client_email'];
    $client_name = $client['client_name'];

    $lawyer_query = mysqli_query($connection, "SELECT email, first_name FROM lawyer WHERE lawyer_id = $lawyer_id");
    $lawyer_data = mysqli_fetch_assoc($lawyer_query);
    $lawyer_email = $lawyer_data['email'];
    $lawyer_name = $lawyer_data['name'];

    if ($new_status == 'Accepted') {
        $subject = "Your Appointment Has Been Accepted";
        $message = "<p>Dear <b>$client_name</b>,<br>Your appointment with our lawyer has been <span style='color:green;'>accepted</span>. We'll see you soon.</p>";
        $lawyer_subject = "You Accepted an Appointment";
        $lawyer_message = "<p>Hello <b>$lawyer_name</b>,<br>You have <span style='color:green;'>accepted</span> an appointment with <b>$client_name</b>.<br>Please prepare accordingly.</p>";
    } elseif ($new_status == 'Rejected') {
        $subject = "Your Appointment Has Been Rejected";
        $message = "<p>Dear <b>$client_name</b>,<br>Unfortunately, your appointment request has been <span style='color:red;'>rejected</span>. Please try booking again later.</p>";
        $lawyer_subject = "You Rejected an Appointment";
        $lawyer_message = "<p>Hello <b>$lawyer_name</b>,<br>You have <span style='color:red;'>rejected</span> an appointment with <b>$client_name</b>.</p>";
    } else {
        $subject = $message = $lawyer_subject = $lawyer_message = "";
    }

    if (!empty($subject) && !empty($message)) {
        sendAppointmentEmail($email, $subject, $message);
    }
    if (!empty($lawyer_subject) && !empty($lawyer_message)) {
        sendAppointmentEmail($lawyer_email, $lawyer_subject, $lawyer_message);
    }

    header("Location: appointments.php");
    exit();
}

// ✅ Search by date logic
$search_date = isset($_POST['search_date']) ? $_POST['search_date'] : '';
if (!empty($search_date)) {
    $result = mysqli_query($connection, "SELECT * FROM appointment_booking WHERE law_id = $lawyer_id AND date = '$search_date' ORDER BY date DESC");
} else {
    $result = mysqli_query($connection, "SELECT * FROM appointment_booking WHERE law_id = $lawyer_id ORDER BY date DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Appointments</title>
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
    <h3 class="mb-4">📅 My Appointments</h3>

    <!-- ✅ Date Filter Form -->
    <form method="POST" class="row justify-content-center mb-4">
      <div class="col-md-3">
        <input type="date" name="search_date" class="form-control" value="<?php echo htmlspecialchars($search_date); ?>">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary">Search</button>
      </div>
      <div class="col-md-2">
        <a href="appointments.php" class="btn btn-secondary">Reset</a>
      </div>
    </form>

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
            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                $status = $row['status'];
                $class = '';
                if ($status == 'Pending') $class = 'bg-warning text-dark';
                elseif ($status == 'Accepted') $class = 'bg-success text-white';
                elseif ($status == 'Rejected') $class = 'bg-danger text-white';

                echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['client_name']}</td>
                  <td>{$row['client_email']}</td>
                  <td>{$row['date']}</td>
                  <td>{$row['time']}</td>
                  <td>
                    <select class='form-select $class' onchange=\"location.href='appointments.php?id={$row['booking_id']}&status='+this.value\">
                      <option value='Pending' " . ($status == 'Pending' ? 'selected' : '') . ">Pending</option>
                      <option value='Accepted' " . ($status == 'Accepted' ? 'selected' : '') . ">Accepted</option>
                      <option value='Rejected' " . ($status == 'Rejected' ? 'selected' : '') . ">Rejected</option>
                    </select>
                  </td>
                </tr>";
                $i++;
              }
            } else {
              echo "<tr><td colspan='6'>No appointments found for the selected date.</td></tr>";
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
