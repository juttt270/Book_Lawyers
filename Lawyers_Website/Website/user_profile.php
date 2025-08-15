<?php
include_once 'header.php';
include_once 'preloder.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// User details
$userQuery = "SELECT * FROM user WHERE u_id = $user_id";
$userResult = mysqli_query($connection, $userQuery);
$user = mysqli_fetch_assoc($userResult);

// Appointments
$appQuery = "SELECT a.*, l.first_name, l.last_name 
             FROM appointment_booking a
             JOIN lawyer l ON a.law_id = l.lawyer_id
             WHERE a.user_id = $user_id";
$appResult = mysqli_query($connection, $appQuery);
?>

<!-- Profile Section Start -->
<div class="container" style="height:65vh;display:flex;align-items:center;justify-content:center;">
    <div class="row w-100">
        <!-- User Info Card -->
        <div class="col-lg-4 col-md-5">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i style="font-size:100px;color:blue;" class="fa-solid fa-user"></i>
                    </div>
                    <h4 class="card-title mb-1">Name: <?php echo $user['first_Name']." ".$user['last_Name']; ?></h4>
                    <p class="text-muted">Email: <?php echo $user['email']; ?></p>
                    <p class="text-muted">Phone: <?php echo $user['phone']; ?></p>
                </div>
            </div>
        </div>

        <!-- Appointments Table -->
        <div class="col-lg-8 col-md-7">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Appointments</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Lawyer</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($appResult) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($appResult)): ?>
                                    <tr>
                                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($row['time'])); ?></td>
                                        <td><?php echo $row['description']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No appointments found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Profile Section End -->

<?php
include_once 'footer.php';
?>