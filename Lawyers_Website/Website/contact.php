<?php
include_once "header.php";
include_once "preloder.php";
?>


    <!-- slider Area Start-->
    <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/law_hero2.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>Contact Us</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!-- ================ contact section start ================= -->
    <section class="contact-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            
             <H3 class="text-muted">Reach out to us anytime. We're here to help!</H3>
        </div>

        <div class="row g-4">
            <!-- Map -->
            <div class="col-md-6">
                <div class="rounded shadow-sm overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.0170064238437!2d67.07182317529666!3d24.863268745145465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ea3db108f41%3A0x42acc4507358b160!2sAptech%20Learning%2C%20Shahrah%20e%20Faisal%20Center!5e0!3m2!1sen!2s!4v1753808087703!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <!-- Contact Info -->
                <div class="mt-4">
                    <h5 class="mb-3 text-dark">Contact Details</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-primary me-2"></i>Karachi, Pakistan</li>
                        <li class="mb-2"><i class="fas fa-envelope text-primary me-2"></i>contact@lawyersite.com</li>
                        <li><i class="fas fa-phone-alt text-primary me-2"></i>+92 123 456 7890</li>
                    </ul>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-6">
  <div class="card shadow border-0">
    <div class="card-body p-4">
      <form id="contactForm" method="POST" action="../Admin_Panel/code.php" novalidate>
        <div class="mb-3">
          <label for="name" class="form-label">Your Name</label>
          <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
          <div class="text-danger small mt-1" id="nameError"></div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Your Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required>
          <div class="text-danger small mt-1" id="emailError"></div>
        </div>

        <div class="mb-3">
          <label for="subject" class="form-label">Subject</label>
          <input type="text" class="form-control" id="subject" name="subject" placeholder="Appointment / Query" required>
          <div class="text-danger small mt-1" id="subjectError"></div>
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea class="form-control" id="message" name="message" rows="5" placeholder="Type your message..." required></textarea>
          <div class="text-danger small mt-1" id="messageError"></div>
        </div>

        <div class="d-grid">
          <button name="contactsubmit" type="submit" class="btn btn-primary btn-lg">Send Message</button>
        </div>
      </form>
    </div>
  </div>
</div>
        </div>
    </div>
</section>

    <!-- ================ contact section end ================= -->

    <!-- Want To Work Start -->
    <div class="wantToWork-area w-padding">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-xl-7 col-lg-9 col-md-8">
                    <div class="wantToWork-caption">
                        <h2>Get Your Answer In Just 5 Minutes</h2>
                        <p>Checking your loan options does not affect your credit score!s</p>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-3 col-md-4">
                    <div class="wantToWork-btn f-right">
                        <a href="#" class="btn btn-ans">Get started <i class="ti-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Want To Work End -->

    <?php
    
    include_once "footer.php";
    ?>


<!-- Add this CSS for red error messages -->
<style>
    label.error {
        color: red;
        font-size: 14px;
        margin-top: 5px;
        display: block;
    }
</style>

<script>
$(document).ready(function(){
    (function($) {
        "use strict";

        // ✅ Custom method: letters and spaces only
        $.validator.addMethod("lettersSpacesOnly", function(value, element) {
            return this.optional(element) || /^[A-Za-z\s]+$/.test(value);
        }, "Only letters and spaces allowed.");

        // ✅ Custom method: letters, digits, spaces
        $.validator.addMethod("lettersDigitsSpaces", function(value, element) {
            return this.optional(element) || /^[A-Za-z0-9\s]+$/.test(value);
        }, "Only letters, digits, and spaces allowed.");

        // ✅ Custom method: letters, digits, space, punctuation
        $.validator.addMethod("messageFormat", function(value, element) {
            return this.optional(element) || /^[A-Za-z0-9\s.,!?'"-]+$/.test(value);
        }, "Invalid characters in message.");

        // ✅ Validate form
        $('#contactForm').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2,
                    lettersSpacesOnly: true
                },
                email: {
                    required: true,
                    email: true
                },
                subject: {
                    required: true,
                    minlength: 4,
                    lettersDigitsSpaces: true
                },
                message: {
                    required: true,
                    minlength: 10,
                    messageFormat: true
                }
            },
            messages: {
                name: {
                    required: "Please enter your name.",
                    minlength: "Name must be at least 2 characters.",
                    lettersSpacesOnly: "Name can only contain letters and spaces."
                },
                email: {
                    required: "Please enter your email.",
                    email: "Enter a valid email."
                },
                subject: {
                    required: "Please enter a subject.",
                    minlength: "Subject must be at least 4 characters.",
                    lettersDigitsSpaces: "Only letters, digits, and spaces are allowed."
                },
                message: {
                    required: "Please enter your message.",
                    minlength: "Message must be at least 10 characters.",
                    messageFormat: "Invalid characters used in message."
                }
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element); // show error below input
            },
            submitHandler: function(form) {
                $(form).ajaxSubmit({
                    type: "POST",
                    data: $(form).serialize(),
                    url: "../Admin_Panel/code.php", // ✅ Adjust if needed
                    success: function(response) {
                        if(response.trim() === "success") {
                            alert('Message Sent Successfully');
                            window.location.href = 'contact.php';
                        } else {
                            alert('Something went wrong. Please try again.');
                        }
                    },
                    error: function() {
                        alert('Server error. Please try again later.');
                    }
                });
            }
        });

    })(jQuery);
});
</script>
