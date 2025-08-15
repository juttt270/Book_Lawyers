<!doctype html>
<html lang="en">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap CSS -->
		<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" integrity="sha384-WskhaSGFgHYWDcbwN70/dfYBj47jz9qbsMId/iRN3ewGhXQFZCSftd1LZCfmhktB" crossorigin="anonymous"> -->
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
		<link rel="stylesheet" href="css/all.css">
		<link rel="stylesheet" href="css/bootstrap.css">
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="css/media.css">
		<title>Rregister As Lawyer</title>
<style>
	body{
		background: linear-gradient(to right, #001f3f, #00c6ff);
		/* background: linear-gradient(to right, #0d0e0eff, #535353ff); */
		color:white;
		position: relative;
	}
	
	.btn-success{
        background-color: #2c3e50;
		border:none;
	}
	.btn-success:hover{
        background-color: #2c3e50c0;
	}
  .has-error .help-block {
  color: red;
}
@media (min-width:600px) and (max-width:1400px) {
	.intro-law{
position:fixed;
top:0px;
	}
	.law-form-con{
		margin-left:40vw;
	}
}
  </style>
	</head>
	<body>
		<section class="registerform">
			<div class="container" style="position:relative;">
				<div class="row">
					<div class="col-md-6 intro-law">
						<h1>Hello Lawyer <i class="fas fa-user-tie"></i> !!</h1>
						<h2>please register your self here <i class="fas fa-hand-point-right"></i></h2>
					</div>
					<div class="col-md-6 law-form-con">
						<form  action="../Admin_panel/code.php"  method="post" enctype="multipart/form-data"  id="validateForm">
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="fname">First Name</label>
									<input type="text" class="form-control" id="first_Name" name="first_Name" placeholder="first name">
									<small class="text-danger error-msg"></small>
								</div>
								<div class="form-group col-md-6">
									<label for="lname">Last Name</label>
									<input type="text" class="form-control" id="lname" name="last_Name" placeholder="last name">
									<small class="text-danger error-msg"></small>
								</div>
							</div>
                            <div class="form-group">
								<label for="email">Email</label>
								<input type="email" class="form-control" id="email" name="email" placeholder="email address">
								<small class="text-danger error-msg"></small>
							</div>
							<div class="form-group">
								<label for="password">Password</label>
								<input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
								<small class="text-danger error-msg"></small>
							</div>
							<div class="form-group">
								<label for="num">Contact Number</label>
								<input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="contact number">
								<small class="text-danger error-msg"></small>
							</div>
							
							<div class="form-group">
								<label for="num">Image</label>
								<input type="file" class="form-control" name="fileToUpload" id="image" oninput="CheckValue(this);"  >
								<small class="text-danger error-msg"></small>
							</div>
							<div class="form-row"><label for="edu"><small>Put Your Last Education</small></label></div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="institute">University / College Name</label>
									<input type="text" class="form-control" id="institute" name="university_College" placeholder="Institute name">
									<small class="text-danger error-msg"></small>
								</div>
								<div class="form-group col-md-3">
									<label for="degree">Degree</label>
									<select id="degree" name="degree" class="form-control">
										<option value=" " selected>Choose...</option>
										<option value="LLB">LLB</option>
										<option value="LLM">LLM</option>
									</select>
								</div>
								<div class="form-group col-md-3">
									<label for="pyear">Passing Year</label>
									<select id="passing_year" name="passing_year" class="form-control">
										<option value=" " selected>Choose...</option>
										<option value="2000">2000</option>
										<option value="2001">2001</option>
										<option value="2002">2002</option>
										<option value="2003">2003</option>
										<option value="2004">2004</option>
										<option value="2005">2005</option>
										<option value="2006">2006</option>
										<option value="2007">2007</option>
										<option value="2008">2008</option>
										<option value="2009">2009</option>
										<option value="2010">2010</option>
										<option value="2011">2011</option>
										<option value="2012">2012</option>
										<option value="2013">2013</option>
										<option value="2014">2014</option>
										<option value="2015">2015</option>
										<option value="2016">2016</option>
										<option value="2017">2017</option>
										<option value="2018">2018</option>
										<option value="2019">2019</option>
										<option value="2016">2020</option>
										<option value="2017">2021</option>
										<option value="2018">2022</option>
										<option value="2019">2023</option>
									</select>
								</div>
							</div>
							<div class="form-row"><label for="edu"><small>Put Your chamber Location </small></label></div>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="address">Full Address</label>
									<input type="text" class="form-control" id="address" name="full_address" placeholder="full address">
									<small class="text-danger error-msg"></small>
								</div>
								<div class="form-group col-md-3">
									<label for="city">City</label>
									<select id="city" name="city" class="form-control">
										<option value=" " selected>Choose...</option>
										<option value="Karachi">Karachi</option>
										<option value="Lahore">Lahore</option>
										<option value="Islamabad">Islamabad</option>
										<option value="Multan">Multan</option>
										<option value="Rawalpindi">Rawalpindi</option>
										<option value="Sahiwal">Sahiwal</option>
										<option value="Bahawalpur">Bahawalpur</option>
										<option value="Bahawalnagar">Bahawalnagar</option>
								</select>
								</div>
								<div class="form-group col-md-3">
									<label for="zip">Zip code</label>
									<input type="text" class="form-control" id="zip" name="zip_code" placeholder="zip code">
									<small class="text-danger error-msg"></small>
								</div>
							</div>
							<div class="form-group">
								<label for="practise">Length of practise</label>
								<select id="practise" name="practise_Length" class="form-control">
									<option value=" " selected>Choose...</option>
									<option value="1-5 years">1-5 years</option>
									<option value="6-10 years">6-10 years</option>
									<option value="11-15 years">11-15 years</option>
									<option value="16-20 years">16-20 years</option>
									<option value="Most Senior">Most Senior</option>
								</select>
							</div>
							<div class="form-group">
								<!--a lawyer can choose 5 category at max-->
								<label for="speciality">Types of case handle</label>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Criminal matter" id="crime">
									<label class="form-check-label" for="crime">
										Criminal matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Civil matter" id="civil">
									<label class="form-check-label" for="civil">
										Civil matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Writ Jurisdiction" id="civil">
									<label class="form-check-label" for="civil">
										Writ Jurisdiction
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Company law" id="com">
									<label class="form-check-label" for="com">
										Company law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Contract law" id="con">
									<label class="form-check-label"  for="con">
										Contract law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox"  name="case_handle[]" value="Commercial matter" id="comm">
									<label class="form-check-label" for="comm">
										Commercial matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Construction law" id="cons">
									<label class="form-check-label" for="cons">
										Construction law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Information Technology" id="it">
									<label class="form-check-label"  for="it">
										Information Technology
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Family Law" id="fam">
									<label class="form-check-label" for="fam">
										Family Law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Religious Matter" id="rel">
									<label class="form-check-label"  for="rel">
										Religious Matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Investment Matter" id="inv">
									<label class="form-check-label" for="inv">
										Investment Matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]" value="Labour Law" id="lab">
									<label class="form-check-label" for="lab">
										Labour Law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Property Law" id="prop">
									<label class="form-check-label" value="Labour Law" for="prop">
										Property Law
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Taxation Matter" id="tax">
									<label class="form-check-label"  for="tax">
										Taxation Matter
									</label>
								</div>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="case_handle[]"  value="Others" id="oth">
									<label class="form-check-label"  for="oth">
										Others
									</label>
								</div>
								<div id="case-error" class="text-danger error-msg mt-1"></div>
							</div>
							<div class="form-group">
								<label for="practise">My Speciality</label>
								<select id="practise" name="speciality" class="form-control">
									<option value=" " selected>Choose...</option>
									<option value="Criminal Law">Criminal law</option>
									<option value="Civil Law">Civil law</option>
									<option value="Writ Jurisdiction">Writ Jurisdiction</option>
									<option value="Company Law">Company law</option>
									<option value="Contract Law">Contract law</option>
									<option value="Commercial Law">Commercial law</option>
									<option value="Construction Law">Construction law</option>
									<option value="IT Law">IT law</option>
									<option value="Family Law">Family law</option>
									<option value="Religious Law">Religious law</option>
									<option value="Investment Law">Investment law</option>
									<option value="Labour Law">Labour law</option>
									<option value="Property Law">Property law</option>
									<option value="Taxation Law">Taxation law</option>

								</select>
							</div>
							<div class="form-group">
								<div class="form-check">
									<input id="accept" name="agree" type="checkbox" value="y" /><strong>I Agree with terms & conditions </strong>
									<div id="case-error" class="text-danger error-msg mt-1"></div>
								</div>
							</div>
							<input name="lawyerRegisteration" type="submit" class="btn btn-block btn-success" value="Register" />
							<!--after signup redirect lawyer login page-->
						</form>
						<p class="text-center mt-3">Already have an account? <a href="../Admin_Panel/login.php" class="text-light">Login here</a></p>
					</div>
				</div>
			</div>
		</section>



		<!-- Optional JavaScript -->
		<!-- jQuery -->

		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>
		<script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
		<script src='http://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js'></script>
		<script src='http://cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js'></script>
<script>
$(document).ready(function () {
    $("#validateForm").on("submit", function (e) {
        let isValid = true;

        // Clear all previous error messages
        $(".error-msg").text("");

        // First Name
        const firstName = $("#first_Name").val().trim();
        if (!/^[A-Za-z\s]{2,}$/.test(firstName)) {
            $("#first_Name").next(".error-msg").text("Enter a valid First Name which is Letters only");
            isValid = false;
        }

        // Last Name
        const lastName = $("#lname").val().trim();
        if (!/^[A-Za-z\s]{2,}$/.test(lastName)) {
            $("#lname").next(".error-msg").text("Enter a valid Last Name which is Letters only");
            isValid = false;
        }

        // Email
        const email = $("#email").val().trim();
        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
            $("#email").next(".error-msg").text("Enter a valid Email");
            isValid = false;
        }

        // Password
        const password = $("#password").val().trim();
        if (password.length < 6) {
            $("#password").next(".error-msg").text("Password must be at least 6 characters");
            isValid = false;
        }

        // Contact Number
        const phone = $("#contact_number").val().trim();
        if (!/^[0-9]{10,15}$/.test(phone)) {
            $("#contact_number").next(".error-msg").text("Enter a valid contact number");
            isValid = false;
        }

        // Image File
        const image = $("#image").val();
        if (image && !/\.(jpg|jpeg|png)$/i.test(image)) {
            $("#image").next(".error-msg").text("Only JPG, JPEG, PNG images allowed");
            isValid = false;
        }

        // Institute
        if ($("#institute").val().trim() === "") {
            $("#institute").next(".error-msg").text("Institute is required");
            isValid = false;
        }

        // Degree
        if ($("#degree").val().trim() === "") {
            $("#degree").next(".error-msg").text("Select your Degree");
            isValid = false;
        }

        // Passing Year
        if ($("#passing_year").val().trim() === "") {
            $("#passing_year").next(".error-msg").text("Select your Passing Year");
            isValid = false;
        }

        // Address
        if ($("#address").val().trim() === "") {
            $("#address").next(".error-msg").text("Address is required");
            isValid = false;
        }

        // City
        if ($("#city").val().trim() === "") {
            $("#city").next(".error-msg").text("Select your City");
            isValid = false;
        }

        // ZIP
        const zip = $("#zip").val().trim();
        if (!/^[0-9]{4,6}$/.test(zip)) {
            $("#zip").next(".error-msg").text("Enter valid Zip Code");
            isValid = false;
        }

        // Practice Length
        if ($("#practise").val().trim() === "") {
            $("#practise").next(".error-msg").text("Select your practice length");
            isValid = false;
        }

        // Case Handle
        const checkedCases = $("input[name='case_handle[]']:checked");
        if (checkedCases.length === 0) {
            $("#case-error").text("Select at least one case");
            isValid = false;
        } else if (checkedCases.length > 5) {
            $("#case-error").text("You can select max 5 cases");
            isValid = false;
        }

        // Speciality
        if ($("select[name='speciality']").val().trim() === "") {
            $("select[name='speciality']").next(".error-msg").text("Select Speciality");
            isValid = false;
        }

        // Terms & Conditions
        if (!$("#accept").is(":checked")) {
            $("#accept").next("label").after("<div class='text-danger error-msg'>You must accept terms</div>");
            isValid = false;
        }

        // Prevent Submit
        if (!isValid) e.preventDefault();
    });
});
</script>

	</body>
</html>