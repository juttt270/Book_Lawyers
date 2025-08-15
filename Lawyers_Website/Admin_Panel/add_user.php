<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register | Find Lawyers</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
      body {
        background: linear-gradient(to right, #001f3f, #00c6ff);
		color:white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }

      .registerform {
        
        padding: 60px 0;
      }

      .registerform h1,
      .registerform h3 {
        /* color: #2c3e50; */
      }

      .form-container {

        /* background: #ffffff; */
        background: linear-gradient(to right, #001f3f, #00c6ff);
		color:white !important;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        margin-top: 35px;
      }

      .form-control {
        border-radius: 6px;
      }

      .form-control:focus {
        border-color: #2c3e50;
        box-shadow: 0 0 0 0.1rem rgba(44, 62, 80, 0.25);
      }

      label {
        font-weight: 600;
        /* color: #34495e; */
      }

      .btn-success {
        
        background-color: #2c3e50;
        border-color: #2c3e50;
        font-weight: 600;
            transition: all 1s ease;
      }

      .btn-success:hover {
        background-color: #2c3e50b9;
        /* background: linear-gradient(to right, #f76c6cff, #f02d2dff) !important; */
        color:white;
      }

      .form-check-label {
        font-weight: 500;
        /* color: #333; */
      }

      .custom-file-input:focus ~ .custom-file-label {
        border-color: #2c3e50;
        box-shadow: 0 0 0 0.1rem rgba(44, 62, 80, 0.25);
      }

      .has-error .help-block {
        color: red;
      }
    </style>
  </head>
  <body>

    <section class="registerform">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-10 form-container">
            <div class="row">
              <div class="col-md-6">
                <h1>Hello !!! <i class="fas fa-hand-paper"></i></h1>
                <h3>Register here to find suitable lawyers <i class="fas fa-hand-point-right"></i></h3>
              </div>
              <div class="col-md-6">
                <form action="code.php" method="POST" enctype="multipart/form-data" id="validateForm">
                  <div class="form-row">
                    <input type="hidden" name ="source" value="admin">
                    <div class="form-group col-md-6">
                      <label for="fname">First Name</label>
                      <input type="text" class="form-control" name="first_Name" id="first_Name" placeholder="First name">
                    </div>
                    <div class="form-group col-md-6">
                      <label for="lname">Last Name</label>
                      <input type="text" class="form-control" name="last_Name" id="last_Name" placeholder="Last name">
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email address">
                  </div>

                  <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
                  </div>

                  <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Contact number">
                  </div>

                  <label><small>Put Your Address Here</small></label>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="full_address">Full Address</label>
                      <input type="text" class="form-control" name="full_address" id="full_address" placeholder="Full address">
                    </div>
                    <div class="form-group col-md-3">
                      <label for="city">City</label>
                      <select id="city" name="city" class="form-control">
                        <option value="">Choose...</option>
                        <option value="Karachi">Karachi</option>
                        <option value="Lahore">Lahore</option>
                        <option value="Islamabad">Islamabad</option>
                        <option value="Multan">Multan</option>
                        <option value="Bahawalpur">Bahawalpur</option>
                        <option value="Hyderabad">Hyderabad</option>
                        <option value="Rawalpindi">Rawalpindi</option>
                        <option value="Bahawalnagar">Bahawalnagar</option>
                      </select>
                    </div>
                    <div class="form-group col-md-3">
                      <label for="zip_code">Zip Code</label>
                      <input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="Zip code">
                    </div>
                  </div>

                  <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="accept" name="agree" value="y">
                    <label class="form-check-label" for="accept">I Agree with Terms & Conditions</label>
                  </div>

                  <button name="submitUserData" type="submit" class="btn btn-block btn-success">Register</button>
                </form>
                <p class="text-center mt-3">Return Back Admin Panel!  <a href="public.php?admindashboard" class="text-light">See Panel</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- ✅ jQuery for validation (after your other scripts) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
  $('#validateForm').submit(function (e) {
    let valid = true;

    // Clear previous errors
    $('.text-danger').remove();

    // Regex patterns
    const nameRegex = /^[A-Za-z\s]+$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{10,15}$/;
    const zipRegex = /^[0-9]{4,6}$/;

    // Get values
    const fname = $('#first_Name').val().trim();
    const lname = $('#last_Name').val().trim();
    const email = $('#email').val().trim();
    const password = $('#password').val();
    const contact = $('#contact_number').val().trim();
    const address = $('#full_address').val().trim();
    const city = $('#city').val();
    const zip = $('#zip_code').val().trim();
    const agreed = $('#accept').is(':checked');

    // First name
    if (fname === '' || !nameRegex.test(fname)) {
      $('#first_Name').after('<small class="text-danger">Enter a valid first name which is letter only.</small>');
      valid = false;
    }

    // Last name
    if (lname === '' || !nameRegex.test(lname)) {
      $('#last_Name').after('<small class="text-danger">Enter a valid last name which is letter only.</small>');
      valid = false;
    }

    // Email
    if (email === '' || !emailRegex.test(email)) {
      $('#email').after('<small class="text-danger">Enter a valid email address.</small>');
      valid = false;
    }

    // Password
    if (password.length < 6) {
      $('#password').after('<small class="text-danger">Password must be at least 6 characters.</small>');
      valid = false;
    }

    // Contact
    if (!phoneRegex.test(contact)) {
      $('#contact_number').after('<small class="text-danger">Enter a valid contact number (10–15 digits).</small>');
      valid = false;
    }

    // Address
    if (address === '') {
      $('#full_address').after('<small class="text-danger">Address is required.</small>');
      valid = false;
    }

    // City
    if (city === '') {
      $('#city').after('<small class="text-danger">Please select your city.</small>');
      valid = false;
    }

    // Zip code
    if (!zipRegex.test(zip)) {
      $('#zip_code').after('<small class="text-danger">Enter a valid zip code (4–6 digits).</small>');
      valid = false;
    }

    // Terms checkbox
    if (!agreed) {
      $('#accept').after('<br><small class="text-danger">You must agree to the terms.</small>');
      valid = false;
    }

    if (!valid) e.preventDefault();
  });
});
</script>

  </body>
</html>
