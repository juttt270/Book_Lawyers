<?php
include('code.php');
$search = "";

$query = "SELECT * FROM lawyer";
// Handle Search
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $search = mysqli_real_escape_string($connection, $_POST['search']);
    $query = "SELECT * FROM lawyer WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%'";
}
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- bootstrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Admin Lawyers</title>
</head>
<body>

<div class="container-fluid" style="margin-top:80px;">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white rounded-top-4">
            <h3 class="mb-0"><i class="fa fa-users me-2"></i>Registered Lawyers</h3>
        </div>

        <div class="card-body table-responsive p-4">
            <!-- 🔍 Search Form -->
            <form method="POST" class="mb-4">
                <div class="input-group w-50">
                    <input type="text" name="search" class="form-control" placeholder="Search lawyer by name..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary ms-2 rounded">Search</button>
                    <a href="public.php?adminlawyers" class="btn btn-secondary ms-2 rounded">Reset</a>
                </div>
            </form>

            <table class="table table-hover table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Lawyer ID</th>
                        <th>First name</th>
                        <th>Last name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Full Address</th>
                        <th>City</th>
                        <th>Zip Code</th>
                        <th>Image</th>
                        <th>University / College</th>
                        <th>Degree</th>
                        <th>Passing Year</th>
                        <th>Practise Length</th>
                        <th>Handle Cases</th>
                        <th>Speciality</th>
                        <th>status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="myTable">
                    <?php
                    while($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?php echo $row["lawyer_id"]; ?></td>
                        <td><?php echo $row["first_name"]; ?></td>
                        <td><?php echo $row["last_name"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td>+92<?php echo $row["contact_Number"]; ?></td>
                        <td><?php echo $row["full_address"]; ?></td>
                        <td><?php echo $row["city"]; ?></td>
                        <td><?php echo $row["zip_code"]; ?></td>
                        <td><img src="images/lawyer/<?php echo $row["image"]; ?>" class="img-fluid rounded-circle" width="100%" alt="User Image"></td>
                        <td><?php echo $row["university_College"]; ?></td>
                        <td><?php echo $row["degree"]; ?></td>
                        <td><?php echo $row["passing_year"]; ?></td>
                        <td><?php echo $row["practise_Length"]; ?></td>
                        <td><?php echo $row["case_handle"]; ?></td>
                        <td><?php echo $row["speciality"]; ?></td>
                        <td>
    <form action="code.php" method="post">
        <input type="hidden" name="lawyer_id" value="<?php echo $row['lawyer_id']; ?>">
        <select style="width:120px !important;" name="status" class="form-select" onchange="this.form.submit()">
            <option value="pending" <?php if($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
            <option value="approved" <?php if($row['status'] == 'approved') echo 'selected'; ?>>Approved</option>
            <option value="rejected" <?php if($row['status'] == 'rejected') echo 'selected'; ?>>Rejected</option>
        </select>
    </form>
</td>
                        <td style="display:flex;">
                            <!-- Delete Button -->
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?php echo $row['lawyer_id']?>">Delete</button>

                            <!-- Update Button -->
                            <button type="button" class="btn btn-success ms-1" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo $row['lawyer_id']; ?>">Update</button>
                        </td>
                    </tr>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="delete<?php echo $row['lawyer_id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="code.php" method="post">
                            <div class="modal-header">
                              <h5 class="modal-title">Delete Box</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <h5>Are you sure want to delete your data??</h5>
                              <input type="hidden" name="lawyer_id" value="<?php echo $row['lawyer_id']?>">
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              <button type="submit" name="delete_lawyer" class="btn btn-danger">Delete</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    <!-- Update Modal -->
                    <div class="modal fade" id="updateModal<?php echo $row['lawyer_id']; ?>" tabindex="-1">
                      <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                          <form action="code.php" method="post" enctype="multipart/form-data">
                            <div class="modal-header">
                              <h5 class="modal-title">Update Lawyer</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="lawyer_id" value="<?php echo $row['lawyer_id']; ?>">
                              <div class="row">
                                <div class="col-md-6">
                                  <label>First Name</label>
                                  <input type="text" name="first_Name" class="form-control" value="<?php echo $row['first_name']; ?>">
                                </div>
                                <div class="col-md-6">
                                  <label>Last Name</label>
                                  <input type="text" name="last_Name" class="form-control" value="<?php echo $row['last_name']; ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                  <label>Email</label>
                                  <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                  <label>Contact</label>
                                  <input type="text" name="contact_number" class="form-control" value="<?php echo $row['contact_Number']; ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                  <label>Full Address</label>
                                  <input type="text" name="full_address" class="form-control" value="<?php echo $row['full_address']; ?>">
                                </div>
                                <div class="col-md-3 mt-2">
                                  <label>City</label>
                                  <input type="text" name="city" class="form-control" value="<?php echo $row['city']; ?>">
                                </div>
                                <div class="col-md-3 mt-2">
                                  <label>Zip Code</label>
                                  <input type="text" name="zip_code" class="form-control" value="<?php echo $row['zip_code']; ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                  <label>University / College</label>
                                  <input type="text" name="university_College" class="form-control" value="<?php echo $row['university_College']; ?>">
                                </div>
                                <div class="col-md-3 mt-2">
                                  <label>Degree</label>
                                  <select name="degree" class="form-control">
                                    <option <?php if($row['degree']=='LLB') echo "selected"; ?>>LLB</option>
                                    <option <?php if($row['degree']=='LLM') echo "selected"; ?>>LLM</option>
                                  </select>
                                </div>
                                <div class="col-md-3 mt-2">
                                  <label>Passing Year</label>
                                  <input type="text" name="passing_year" class="form-control" value="<?php echo $row['passing_year']; ?>">
                                </div>
                                <div class="col-md-4 mt-2">
                                  <label>Practice Length</label>
                                  <select name="practise_Length" class="form-control">
                                    <?php
                                      $options = ["1-5 years", "6-10 years", "11-15 years", "16-20 years", "Most Senior"];
                                      foreach($options as $opt){
                                          $sel = $row['practise_Length'] == $opt ? 'selected' : '';
                                          echo "<option value='$opt' $sel>$opt</option>";
                                      }
                                    ?>
                                  </select>
                                </div>
                                <div class="col-md-4 mt-2">
                                  <label>Speciality</label>
                                  <input type="text" name="speciality" class="form-control" value="<?php echo $row['speciality']; ?>">
                                </div>
                                <div class="col-md-4 mt-2">
                                  <label>Upload New Image</label>
                                  <input type="file" name="fileToUpload" class="form-control">
                                  <small>Current: <img src="images/lawyer/<?php echo $row['image']; ?>" width="50"></small>
                                </div>
                                <div class="col-md-12 mt-2">
                                  <label>Case Handle (comma separated)</label>
                                  <input type="text" name="case_handle" class="form-control" value="<?php echo $row['case_handle']; ?>">
                                </div>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="submit" name="updateLawyerBtn" class="btn btn-primary">Update</button>
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
