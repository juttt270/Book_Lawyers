<!-- Main Content -->
<div id="content" style="margin-top:80px;">
    <div class="container-fluid">
        <!-- Dashboard Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 fw-bold text-dark"><i class="fa-solid fa-gauge-high me-2"></i>Dashboard Overview</h1>
        </div>

        <!-- Summary Cards -->
        <div class="row g-4 justify-content-around">
            <!-- Total Lawyers -->
            <div class="col-xl-3 col-md-6">
                <a style="text-decoration:none;" href="public.php?adminlawyers">
                    <div class="card shadow border-0 rounded-4"
                        style="background: linear-gradient(135deg, #0d6efd, #3d8bfd);">
                        <div class="card-body text-white">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-uppercase small fw-semibold" style="opacity: 0.9;">Lawyers (Total)
                                    </div>
                                    <div class="fs-1 fw-bold" style="text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);">
                                        <?php
                                        $query = "SELECT COUNT(*) as total FROM lawyer";
                                        $query_run = mysqli_query($connection, $query);
                                        $row = mysqli_fetch_assoc($query_run);
                                        echo $row['total'];
                                        ?>
                                    </div>
                                </div>
                                <div>
                                    <i class="fa-solid fa-scale-balanced fa-3x"
                                        style="opacity: 0.9; text-shadow: 1px 1px 3px rgba(0,0,0,0.6);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Clients -->
            <div class="col-xl-3 col-md-6">
                <a style="text-decoration:none;" href="public.php?adminuser">
                    <div class="card shadow border-0 rounded-4"
                        style="background: linear-gradient(135deg, #198754, #33c58d);">
                        <div class="card-body text-white">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-uppercase small fw-bold">Clients (Total)</div>
                                    <div class="fs-2 fw-bolder">
                                        <?php
                                        $query = "SELECT COUNT(*) as total FROM user where role='user'";
                                        $query_run = mysqli_query($connection, $query);
                                        $row = mysqli_fetch_assoc($query_run);
                                        echo $row['total'];
                                        ?>
                                    </div>
                                </div>
                                <div>
                                    <i class="fa-solid fa-users-gear fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Appointments -->
            <div class="col-xl-3 col-md-6">
                <div class="card shadow border-0 rounded-4"
                    style="background: linear-gradient(135deg, #ffc107, #ffd65b);">
                    <div class="card-body text-dark">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-uppercase small fw-bold">Appointments (Total)</div>
                                <div class="fs-2 fw-bolder">
                                    <?php
                                    $query = "SELECT COUNT(*) as total FROM appointment_booking";
                                    $query_run = mysqli_query($connection, $query);
                                    $row = mysqli_fetch_assoc($query_run);
                                    echo $row['total'];
                                    ?>
                                </div>
                            </div>
                            <div>
                                <i class="fa-solid fa-calendar-check fa-2x text-dark opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Appointments Section -->
        <!-- Appointment Activity Section -->
        <div class="mt-5 mb-3">
            <h2 class="fw-bold text-dark">
                <i class="fa-solid fa-list-check me-2 text-dark"></i>
                Appointment Activity
            </h2>
        </div>

        <section class="bookingrqst mb-5">
            <div class="container-fluid px-0">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-gradient text-white rounded-top-4"
                        style="background: linear-gradient(135deg, #0d6efd, #3d8bfd);">
                        <h5 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-check me-2"></i>Recent Bookings</h5>
                    </div>
                    <div class="card-body table-responsive p-4">
                        <table class="table table-hover table-bordered align-middle text-center mb-0">
                            <thead class="table-dark text-uppercase small">
                                <tr>
                                    <th><i class="fa-solid fa-hashtag"></i> ID</th>
                                    <th><i class="fa-solid fa-calendar-days"></i> Date</th>
                                    <th><i class="fa-solid fa-align-left"></i> Description</th>
                                    <th><i class="fa-solid fa-user-tag"></i> UserID</th>
                                    <th><i class="fa-solid fa-user-shield"></i> LawyerID</th>
                                    <th><i class="fa-solid fa-user"></i> User Name</th>
                                    <th><i class="fa-solid fa-user"></i> Lawyer Name</th>
                                    <th><i class="fa-solid fa-circle-info"></i> Status</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <?php
                                // $result = mysqli_query($connection,
                                //  "SELECT * FROM appointment_booking ");
                                $result = mysqli_query($connection, "
    SELECT 
        appointment_booking.booking_id,
        appointment_booking.user_id,
        appointment_booking.law_id,
        appointment_booking.date,
        appointment_booking.description,
        appointment_booking.status,
        user.first_name AS client_first,
        user.last_name AS client_last,
        lawyer.first_name AS lawyer_first,
        lawyer.last_name AS lawyer_last
    FROM appointment_booking
    INNER JOIN user ON appointment_booking.user_id = user.u_id
    INNER JOIN lawyer ON appointment_booking.law_id = lawyer.lawyer_id
    ORDER BY appointment_booking.booking_id DESC
");

                                foreach ($result as $row) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row["booking_id"]; ?></td>
                                        <td><?php echo $row["date"]; ?></td>
                                         <td><?php echo $row["description"]; ?></td>
                                        <td><?php echo $row["user_id"]; ?></td>
                                        <td><?php echo $row["law_id"]; ?></td>
                                        <td><?php echo $row["client_first"] . ' ' . $row["client_last"]; ?></td>
<td><?php echo $row["lawyer_first"] . ' ' . $row["lawyer_last"]; ?></td>

                                        <td>
                                            <?php
                                            if ($row["status"] == "Pending") {
                                                echo '<span class="badge bg-warning text-dark"><i class="fa-solid fa-hourglass-half me-1"></i>Pending</span>';
                                            } elseif ($row["status"] == "Accepted") {
                                                echo '<span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i>Approved</span>';
                                            } elseif ($row["status"] == "Rejected") {
                                                echo '<span class="badge bg-danger"><i class="fa-solid fa-circle-xmark me-1"></i>Rejected</span>';
                                            } else {
                                                echo '<span class="badge bg-secondary">Unknown</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>


    </div>
</div>