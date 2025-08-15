<?php
include('code.php');

// Search logic
$search = "";
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $search = mysqli_real_escape_string($connection, $_POST['search']);
    $query = "SELECT * FROM user WHERE role='user' AND (first_Name LIKE '%$search%' OR last_Name LIKE '%$search%')";
} else {
    $query = "SELECT * FROM user WHERE role='user'";
}
$result = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex" id="wrapper" style="margin-top:80px;">
<section class="bookingrqst">
    <div class="container " style="margin-left:5px;margin-top:20px;">
        <div class="card shadow-lg border-0 rounded-4 ">
            <div class="card-header text-white rounded-top-4" style="background-color:#343a40;">
                <h3 class="mb-0"><i class="fa fa-users me-2"></i>Registered Users</h3>
            </div>

            <div class="card-body table-responsive p-4">

                <!-- 🔍 Search Form -->
                <form method="POST" class="mb-3 d-flex justify-content-end">
                    <input type="text" name="search" class="form-control w-25 me-2" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a class="btn btn-secondary ms-2 rounded" href="public.php?adminuser">Reset</a>
                </form>

                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>User ID</th>
                            <th>First name</th>
                            <th>Last name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Contact Number</th>
                            <th>Full Address</th>
                            <th>City</th>
                            <th>Zip Code</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="myTable">
                        <?php foreach ($result as $row) { ?>
                        <tr>
                            <td><?php echo $row["u_id"]; ?></td>
                            <td><?php echo $row["first_Name"]; ?></td>
                            <td><?php echo $row["last_Name"]; ?></td>
                            <td><?php echo $row["email"]; ?></td>
                            <td><?php echo $row["password"]; ?></td>
                            <td><?php echo $row["phone"]; ?></td>
                            <td><?php echo $row["address"]; ?></td>
                            <td><?php echo $row["city"]; ?></td>
                            <td><?php echo $row["zipcode"]; ?></td>
                            <td style="display:flex;justify-content:space-between;">
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?php echo $row['u_id']?>">Delete</button>
                                <button type="button" class="btn btn-success ms-2" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo $row['u_id']; ?>">Update</button>
                            </td>
                        </tr>

                        <!-- 🗑 Delete Modal -->
                        <div class="modal fade" id="delete<?php echo $row['u_id']?>" tabindex="-1">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <form action="code.php" method="post">
                                <div class="modal-header">
                                  <h5 class="modal-title">Delete Confirmation</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                  <p>Are you sure you want to delete this user?</p>
                                  <input type="hidden" name="u_id" value="<?php echo $row['u_id']; ?>">
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                  <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>

                        <!-- ✏️ Update Modal -->
                        <div class="modal fade" id="updateModal<?php echo $row['u_id']; ?>" tabindex="-1">
                          <div class="modal-dialog modal-lg">
                            <form action="code.php" method="POST">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Update User</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                  <input type="hidden" name="u_id" value="<?php echo $row['u_id']; ?>">
                                  <div class="row">
                                    <div class="col-md-6">
                                      <label>First Name</label>
                                      <input type="text" name="first_Name" class="form-control" value="<?php echo $row['first_Name']; ?>">
                                    </div>
                                    <div class="col-md-6">
                                      <label>Last Name</label>
                                      <input type="text" name="last_Name" class="form-control" value="<?php echo $row['last_Name']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>Email</label>
                                      <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>Password</label>
                                      <input type="text" name="password" class="form-control" value="<?php echo $row['password']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>Phone</label>
                                      <input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>Address</label>
                                      <input type="text" name="address" class="form-control" value="<?php echo $row['address']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>City</label>
                                      <input type="text" name="city" class="form-control" value="<?php echo $row['city']; ?>">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                      <label>Zipcode</label>
                                      <input type="text" name="zipcode" class="form-control" value="<?php echo $row['zipcode']; ?>">
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="submit" name="update_user" class="btn btn-primary">Update</button>
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>

                        <?php } ?>
                    </tbody>
                </table>

                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="alert alert-warning text-center">No users found matching your search.</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
