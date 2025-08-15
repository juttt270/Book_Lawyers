<?php
include_once('header.php');
include_once('preloder.php');

if (isset($_GET['id'])) {
    $lawyer_id = $_GET['id'];
    $query = "SELECT * FROM lawyer WHERE lawyer_id = $lawyer_id";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No lawyer selected.";
    exit;
}
?>

<style>
    .info-box {
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 15px 20px;
        margin-bottom: 15px;
        border-radius: 8px;
        background-color: #fff;
    }
</style>

<div class="container my-5">
    <!-- Lawyer Profile Card -->
    <div class="card shadow-lg mb-5 border-0">
        <div class="row g-0">
            <!-- Lawyer Image Column -->
            <div class="col-md-4 d-flex align-items-center justify-content-center bg-light py-4">
                <img src="../Admin_Panel/images/lawyer/<?php echo $row['image']; ?>" 
                     alt="<?php echo $row['first_name'] . ' ' . $row['last_name']; ?>" 
                     class="img-fluid rounded-circle shadow-sm" 
                     style="width: 220px; height: 220px; object-fit: cover;">
            </div>
            
            <!-- Lawyer Info Column -->
            <div class="col-md-8">
                <div class="card-body p-4">
                    <h1 class="card-title text-primary mb-3"><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></h1>
                    <h5 class="text-muted mb-4"><?php echo $row['speciality']; ?></h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="fas fa-envelope me-2 text-secondary"></i> <?php echo $row['email']; ?></p>
                            <p class="mb-2"><i class="fas fa-phone me-2 text-secondary"></i> <?php echo $row['contact_Number']; ?></p>
                            <p class="mb-2"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <?php echo $row['city']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="fas fa-graduation-cap me-2 text-secondary"></i> <?php echo $row['degree']; ?></p>
                            <p class="mb-2"><i class="fas fa-university me-2 text-secondary"></i> <?php echo $row['university_College']; ?></p>
                            <p class="mb-2"><i class="fas fa-briefcase me-2 text-secondary"></i> <?php echo $row['practise_Length']; ?> experience</p>
                        </div>
                    </div>
                    
                    <div class="bg-light p-3 rounded mb-3">
                        <p class="mb-1"><strong>Address:</strong> <?php echo $row['full_address']; ?></p>
                        <p class="mb-0"><strong>Cases Handled:</strong> <?php echo $row['case_handle']; ?></p>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="lawyers.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal">
                            <i class="fas fa-calendar-check me-2"></i>Book Appointment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Appointment Modal -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="appointmentModalLabel">
                        Book Appointment with <?php echo $row['first_name'] ." ". $row['last_name']; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="booking_appointment.php" method="POST" id="appointmentForm">
                        <input type="hidden" name="lawyer_id" value="<?php echo $row['lawyer_id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="client_name" class="form-control" required value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>">
                             <div class="text-danger small mt-1" id="nameError"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="client_email" class="form-control" value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>" required>
                            <div class="text-danger small mt-1" id="emailError"></div>
                           
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Preferred Date</label>
                                <input type="date" name="appointment_date" class="form-control" required>
                                <div class="text-danger small mt-1" id="dateError"></div>
                                <!-- <div class="invalid-feedback" id="dateError">Please select a date</div> -->
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preferred Time</label>
                                <input type="time" name="appointment_time" class="form-control" required>
                                <div class="text-danger small mt-1" id="timeError"></div>
                                <!-- <div class="invalid-feedback" id="timeError">Please select a time</div> -->
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Message (Optional)</label>
                            <textarea name="message" rows="3" class="form-control" placeholder="Briefly describe your legal needs..."></textarea>
                            <div class="text-danger small mt-1" id="msgError"></div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="book_appointment" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Appointment Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<?php include_once('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    $('#appointmentForm').submit(function (e) {
      let valid = true;

      // Clear all previous error messages
      $('#nameError, #emailError, #dateError, #timeError').text('');

      // Get field values
      let name = $('input[name="client_name"]').val().trim();
      let email = $('input[name="client_email"]').val().trim();
      let date = $('input[name="appointment_date"]').val();
      let time = $('input[name="appointment_time"]').val();
      let msg = $('textarea[name="message"]').val();

      // Name validation
      let nameRegex = /^[A-Za-z\s]+$/;
      if (!nameRegex.test(name)) {
        $('#nameError').text("Please enter a valid name (letters only).");
        valid = false;
      }

      // Email validation
      let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        $('#emailError').text("Please enter a valid email address.");
        valid = false;
      }

      // Date validation
      let today = new Date().toISOString().split("T")[0];
      if (date < today) {
        $('#dateError').text("Please select a date that is today or later.");
        valid = false;
      }

      // Time validation
      if (time === "") {
        $('#timeError').text("Please select a preferred time.");
        valid = false;
      }

      // message validation
      let msgRegex = /^[A-Za-z\s\d]+$/;
      if (!msgRegex.test(msg)) {
        $('#msgError').text("Please enter a valid message.");
        valid = false;
      }

      if (!valid) {
        e.preventDefault(); // Stop form if validation fails
      }
    });
  });
</script>