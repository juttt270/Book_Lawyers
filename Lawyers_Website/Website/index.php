<?php
 include_once "header.php";
    include_once "preloder.php";
 ?>
 <style>
    .hc{
        font-size:50px;
        color:red;
        padding-bottom:20px;
    }
 </style>
    <main>
 <!-- <div class="rounded" style="position:absolute;top:90px;right:0px; z-index:10; width: 100vw; background-color: transparent;">
     <div class="container-fluid">
        <form action="lawyers.php" method="GET" class="row justify-content-end g-1">
            <div class="col-lg-3 col-md-5 col-sm-8">
                <input type="text" name="search" class="form-control form-control-lg" 
                       placeholder="Search lawyers by name" 
                       style="border-radius: 10px; padding-left: 20px;">
                       </div>
            <div class="col-lg-3 col-md-5 col-sm-8">
                <input type="text" name="city" class="form-control form-control-lg" 
                       placeholder="Search lawyers by city"   
                       style="border-radius: 10px; padding-left: 20px;">
            </div>
            <div class="col-lg-3 col-md-5 col-sm-8">
                <input type="text" name="speciality" class="form-control form-control-lg" 
                       placeholder="Search lawyers by speciality" 
                       style="border-radius: 10px; padding-left: 20px;">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-lg px-4" 
                        style="border-radius: 10px;">
                    Search
                </button>
            </div>
        </form>
    </div>
</div> -->
  <!-- Hero Section with Search -->
<!-- <section class="bg-gray text-white py-5 position-relative" style="background: url('your-banner.jpg') center/cover no-repeat; min-height: 350px;">
    <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center">
        <h1 class="display-5 fw-bold mb-3">Find the Best Lawyers</h1>
        <p class="lead mb-4">Search by name, city, or speciality in one click</p>

        Search Box
        <div class="bg-white shadow-lg rounded-3 p-3 p-md-4" style="max-width: 900px; width: 100%;">
            <form method="GET" action="lawyers.php" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="e.g. Mudassir">
                </div>
                <div class="col-md-3">
                        <input type="text" name="city" placeholder="e.g. Karachi" class="form-control">
                </div>
                <div class="col-md-3">
                        <input type="text" name="speciality" placeholder="e.g. Criminal" class="form-control">
                </div>
              
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Search</button>
                </div>
            </form>
        </div>
    </div>
</section> -->
<!-- Search Toggle Button -->
<div class="position-absolute end-0"style="top: 85px; z-index: 1050;">
    <button id="searchToggle" class="btn btn-light rounded shadow-sm p-2">
        <i style="font-weight:1000 !important;font-size:50px;" class="bi bi-search"></i>
    </button>
</div>

<!-- Hidden Search Form -->
<div id="searchForm" class="position-absolute end-0 m-3 bg-white shadow-lg rounded-3 p-3 " 
     style="width: 320px; display: none; z-index: 1050;top: 75px;">
    <form method="GET" action="lawyers.php" class="row g-2">
        <div class="col-12">
            <input type="text" name="search" class="form-control" placeholder="Search by Name">
        </div>
        <div class="col-12">
             <input type="text" name="city" class="form-control" placeholder="Search by city">
            <!-- <select name="city" class="form-select">
                <option value="">Select City</option>
                <?php
                $cityQuery = "SELECT DISTINCT city FROM lawyer";
                $cityResult = mysqli_query($connection, $cityQuery);
                while ($rowCity = mysqli_fetch_assoc($cityResult)) {
                    echo "<option value='{$rowCity['city']}'>{$rowCity['city']}</option>";
                }
                ?>
            </select> -->
        </div>
        <div class="col-12">
             <input type="text" name="speciality" class="form-control" placeholder="Search by speciality">
            <!-- <select name="speciality" class="form-select">
                <option value="">Select Speciality</option>
                <?php
                $specQuery = "SELECT DISTINCT speciality FROM lawyer";
                $specResult = mysqli_query($connection, $specQuery);
                while ($rowSpec = mysqli_fetch_assoc($specResult)) {
                    echo "<option value='{$rowSpec['speciality']}'>{$rowSpec['speciality']}</option>";
                }
                ?>
            </select> -->
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- JS for Toggle -->
<script>
    const searchToggle = document.getElementById('searchToggle');
    const searchForm = document.getElementById('searchForm');

    searchToggle.addEventListener('click', () => {
        if (searchForm.style.display === "none") {
            searchForm.style.display = "block";
        } else {
            searchForm.style.display = "none";
        }
    });
</script>

 <!-- slider Area Start-->
        <div class="slider-area ">
            <div class="slider-active">
                <!-- Single Slider -->
                <div class="single-slider slider-height d-flex align-items-center" data-background="assets/img/hero/h1_hero.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-9 col-md-9">
                                <div class="hero__caption">
                                    <p data-animation="fadeInUp" data-delay=".6s">Professional lawyers</p>
                                    <h1 data-animation="fadeInUp" data-delay=".4s" >We will fight<br>
                                        for you like a friend </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider-bottom"  >
                        <div class="slider-bottom-cap" data-animation="fadeInLeft" data-delay=".6s">
                            <p>Schedule a Free Consultation 24/7</p>
                            <span>01654.066.456</span>
                        </div>
                        <div class="slider-video d-flex align-items-center" data-animation="fadeInRight" data-delay=".8s">
                            <a class="popup-video ani-btn" href="https://www.youtube.com/watch?v=1aP-TXUpNoU">
                            <img src="assets/img/icon/video_btn.png" alt="">
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Single Slider -->
                <div class="single-slider slider-height d-flex align-items-center" data-background="assets/img/hero/h1_hero.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-9 col-md-9">
                                <div class="hero__caption">
                                    <p data-animation="fadeInUp" data-delay=".6s">Professional lawyers</p>
                                    <h1 data-animation="fadeInUp" data-delay=".4s" >We will fight<br>
                                        for you like a friend </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider-bottom"  >
                        <div class="slider-bottom-cap" data-animation="fadeInLeft" data-delay=".4s">
                            <p>Schedule a Free Consultation 24/7</p>
                            <span>01654.066.456</span>
                        </div>
                        <div class="slider-video d-flex align-items-center" data-animation="fadeInRight" data-delay=".8s">
                            <a class="popup-video" href="https://www.youtube.com/watch?v=1aP-TXUpNoU">
                            <img src="assets/img/icon/video_btn.png" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <!-- slider Area End-->

        <section class="stats-theme">
  <div class="container">
    <div class="row justify-content-center">
      
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="stat-card">
          <!-- <img src="assets/img/icon/services_icon_1" alt="icon"> -->
           <i class="fa-solid fa-users hc"></i>
          <h4>100+</h4>
          <p>Expert Attorneys</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="stat-card">
          <!-- <img src="assets/img/icon/intro-icon2.svg" alt="icon"> -->
           <i class="fa-solid fa-face-smile hc"></i>
          <h4>250+</h4>
          <p>Happy Clients</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="stat-card">
          <!-- <img src="assets/img/icon/intro-icon3.svg" alt="icon"> -->
           <i class="fa-solid fa-circle-check hc"></i>
          <h4>330+</h4>
          <p>Cases Completed</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="stat-card">
          <!-- <img src="assets/img/icon/intro-icon4.svg" alt="icon"> -->
           <i class="fa-solid fa-door-closed hc"></i>
          <h4>28+</h4>
          <p>Cases Closed</p>
        </div>
      </div>

    </div>
  </div>
</section>

        <!-- About Law Start-->
        <div class="about-low-area about-bg about-padding">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-5">
                        <!-- section tittle -->
                        <div class="section-tittle section-tittle-l mb-70">
                            <h2>About Just Law</h2>
                        </div>
                        <div class="about-caption mb-100">
                            <p>Finding a lawyer who not only understands the law but also genuinely cares about their client's concerns is rare — but that’s exactly what we experienced here. From the very first consultation, we were treated with professionalism, empathy, and clarity.</p>
                           <!-- Counter Up -->
                            <div class="count-clients">
                                <div class="single-counter text-center">
                                    <span class="counter">250</span>
                                    <p>Happy Clients</p>
                                </div>
                                <div class="single-counter text-center">
                                    <span class="counter">920</span>
                                    <p>Wining Case</p>
                                </div>
                           </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-7">
                        <!-- about-img -->
                        <div class="about-img ">
                            <div class="about-font-img f-left">
                                <img src="assets/img/about/about-low-front.jpg" alt="">
                            </div>
                            <div class="about-back-img f-right d-none d-md-block">
                                <img src="assets/img/about/about-low-back.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About Law End-->

        <!-- Recent-case-area Start -->
        <section class="recent-case-area section-padding30">
            <div class="container">
                <!--Section Tittle  -->
                <div class="row ">
                    <div class="col-xl-12">
                        <div class="section-tittle text-center mb-70">
                            <h2>Recent Case Studies</h2>
                        </div>
                    </div>
                </div>
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-6 col-lg-6">
                        <div class="properties__button">
                            <!--Nav Button  -->
                            <nav>                                                                     
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Vehicle Accident</a>
                                    <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false"> Health Law</a>
                                    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Insurance Law </a>
                                    <a class="nav-item nav-link" id="nav-last-tab" data-toggle="tab" href="#nav-last" role="tab" aria-controls="nav-contact" aria-selected="false"> Bankruptcy</a>
                                </div>
                            </nav>
                            <!--End Nav Button  -->
                         </div>
                    </div>
                </div>
                    <!-- Nav Card -->
                    <div class="tab-content" id="nav-tabContent">
                        <!-- card one -->
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                            
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_1.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Accidental</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Car Accident Insurance Critical Case</h4>
                                            <p>Representation in criminal trials, investigations, and appeals to protect your legal rights.</p>
                                        <a href="accidential.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_2.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Devorce</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Legal Separation & Devorce Case</h4>
                                            <p>Support in divorce, child custody, domestic violence, maintenance, and inheritance disputes.</p>
                                            <a href="devorce.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_3.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Study</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Boys Case Study Critical Family Case</h4>
                                            <p>Empower your future with the knowledge of justice — study law and shape the world with your words.</p>
                                            <a href="study.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card two -->
                        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_2.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Devorce</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                           <h4>Legal Separation & Devorce Case</h4>
                                            <p>Support in divorce, child custody, domestic violence, maintenance, and inheritance disputes.</p>
                                            <a href="devorce.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_1.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Accidental</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Car Accident Insurance Critical Case</h4>
                                            <p>Representation in criminal trials, investigations, and appeals to protect your legal rights.</p>
                                            <a href="accidential.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_3.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Study</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Boys Case Study Critical Family Case</h4>
                                            <p>Empower your future with the knowledge of justice — study law and shape the world with your words.</p>
                                            <a href="study.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card three -->
                        <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_3.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Study</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Boys Case Study Critical Family Case</h4>
                                            <p>Empower your future with the knowledge of justice — study law and shape the world with your words.</p>
                                            <a href="study.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_1.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Accidental</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Car Accident Insurance Critical Case</h4>
                                            <p>Representation in criminal trials, investigations, and appeals to protect your legal rights.</p>
                                            <a href="accidential.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_2.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Devorce</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Legal Separation & Devorce Case</h4>
                                            <p>Support in divorce, child custody, domestic violence, maintenance, and inheritance disputes.</p>
                                            <a href="devorce.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card foure -->
                        <div class="tab-pane fade" id="nav-last" role="tabpanel" aria-labelledby="nav-last-tab">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_2.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Devorce</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Legal Separation & Devorce Case</h4>
                                            <p>Support in divorce, child custody, domestic violence, maintenance, and inheritance disputes..</p>
                                            <a href="devorce.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_1.png" alt="">
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Accidental</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Car Accident Insurance Critical Case</h4>
                                            <p>Representation in criminal trials, investigations, and appeals to protect your legal rights.</p>
                                            <a href="accidential.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <div class="single-practice mb-30">
                                        <div class="practice-img">
                                            <img src="assets/img/legal/legal_3.png" alt="">
            
                                            <!-- "practice-icon-->
                                            <div class="practice-icon">
                                                <span>Study</span>
                                            </div>
                                        </div>
                                        <div class="practice-caption2">
                                            <h4>Boys Case Study Critical Family Case</h4>
                                            <p>Empower your future with the knowledge of justice — study law and shape the world with your words.</p>
                                            <a href="study.php" class="read-more1">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- End Nav Card -->
                </div>
        </section>
        <!-- Recent-case-area End -->

        <!-- Testimonial Start -->
        <div class="testimonial-area testimonial-padding" data-background="assets/img/testmonial/testi_bg.png">
            <div class="container">
                <!--Section Tittle  -->
                <div class="row ">
                    <div class="col-xl-12">
                        <div class="section-tittle section-tittle-testi text-center mb-45">
                            <h2>Words From Clients</h2>
                        </div>
                    </div>
                </div>
                <!-- Testimonial contents -->
               <div class="row d-flex justify-content-center">
                    <div class="col-xl-8 col-lg-8 col-md-10">
                        <div class="h1-testimonial-active dot-style">
                            <!-- Single Testimonial -->
                            <div class="single-testimonial text-center">
                                 <!-- Testimonial Content -->
                                <div class="testimonial-caption ">
                                    <div class="testimonial-top-cap">
                                        <p>"Working with this team was an absolute pleasure from start to finish. They not only listened carefully to our requirements but also brought creative suggestions and technical expertise that elevated our project beyond expectations. Communication was always smooth, deadlines were respected, and every milestone was delivered with a high level of professionalism. It's rare to find such a combination of talent, reliability, and genuine care for the client's vision."</p>
                                    </div>
                                    <!-- founder -->
                                    <div class="testimonial-founder  ">
                                        <div class="founder-img">
                                           <img src="assets/img/testmonial/Homepage_testi_1.png" alt="">
                                           <span>Devid jonathan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Single Testimonial -->
                            <div class="single-testimonial text-center">
                                 <!-- Testimonial Content -->
                                <div class="testimonial-caption ">
                                    <div class="testimonial-top-cap">
                                        <p>"Working with this team was an absolute pleasure from start to finish. They not only listened carefully to our requirements but also brought creative suggestions and technical expertise that elevated our project beyond expectations. Communication was always smooth, deadlines were respected, and every milestone was delivered with a high level of professionalism. It's rare to find such a combination of talent, reliability, and genuine care for the client's vision."</p>
                                    </div>
                                    <!-- founder -->
                                    <div class="testimonial-founder  ">
                                        <div class="founder-img">
                                           <img src="assets/img/testmonial/Homepage_testi_1.png" alt="">
                                           <span>Devid jonathan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Single Testimonial -->
                            <div class="single-testimonial text-center">
                                 <!-- Testimonial Content -->
                                <div class="testimonial-caption ">
                                    <div class="testimonial-top-cap">
                                        <p>"Working with this team was an absolute pleasure from start to finish. They not only listened carefully to our requirements but also brought creative suggestions and technical expertise that elevated our project beyond expectations. Communication was always smooth, deadlines were respected, and every milestone was delivered with a high level of professionalism. It's rare to find such a combination of talent, reliability, and genuine care for the client's vision."</p>
                                    </div>
                                    <!-- founder -->
                                    <div class="testimonial-founder  ">
                                        <div class="founder-img">
                                           <img src="assets/img/testmonial/Homepage_testi_1.png" alt="">
                                           <span>Devid jonathan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
        </div>
        <!-- Testimonial End -->

        <!-- Lawyers Start -->
        <div class="teams-area section-padding30">
            <div class="container">
                <div class="row ">
                    <div class="col-xl-12">
                        <div class="section-tittle section-tittle-f text-center mb-70">
                            <h2>Top Lawyers</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                    $lawyerdata=mysqli_query($connection, "SELECT * FROM lawyer limit 3");
                    foreach ($lawyerdata as $lawyer) {
                    ?>
                     <div class="col-xl-4 col-lg-4 col-md-4 rounded mt-2" style=" max-height:500px;">
                        <div class="single-teams text-center h-100">
                            <div class="team-img" style="height:60%; ">
                                <img style="width:85%;" height="100%" class="rounded" src="../Admin_Panel/images/lawyer/<?php echo $lawyer['image']?>" alt="<?php echo $lawyer['image']?>">
                            </div>
                            <div class="team-caption" style="box-shadow: 1px 1px 10px #eee;width:85%;margin:0 auto;">
                                <h4><a href="lawyerProfile.php?id=<?php echo $lawyer['lawyer_id']?>"><?php echo $lawyer['first_name'].$lawyer['last_name']?></a></h4>
                                <span>Experience: <?php echo $lawyer['practise_Length']?></span>
                                <br>
                                <p>Speciallity: <?php echo $lawyer['speciality']?></p>
                                <button class="btn" ><a style="color:inherit;" href="lawyerProfile.php?id=<?php echo $lawyer['lawyer_id']?>">See Profile</a></button>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                </div>
                <div class="row mt-2">
                    <div class="col-xl-12">
                        <div class="view-btn text-center mt-30">
                            <a href="lawyers.php" class="btn btn-danger">View All Lawyers</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Lawyers End-->
                    <!-- Reviews Section -->
<div class="container my-5" style="max-width:700px; margin:3rem auto; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color:#333;">
    <h2 class="mb-4 text-center" style="font-weight:700; color:#2c3e50; margin-bottom:2rem; text-transform:uppercase; letter-spacing:1.5px; text-align:center;">User Reviews</h2>

    <?php if(isset($_SESSION['user_id'])): ?>
        <form action="../Admin_panel/code.php" method="POST" class="mb-5" style="background:#f9f9f9; padding:1.8rem 2rem; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.07); transition: box-shadow 0.3s ease;">
            <div class="mb-3" style="margin-bottom:1rem;">
                <label for="review" class="form-label" style="font-weight:600; color:#34495e; display:block; margin-bottom:0.5rem;">Write your review</label>
                <textarea name="review" id="review" class="form-control" rows="3" placeholder="Your review here..." required
                    style="border-radius:8px; border:1.5px solid #bdc3c7; font-size:1rem; width:100%; padding:0.5rem; transition: border-color 0.3s ease; resize:none;"></textarea>
            </div>
            <button type="submit" name="submit_review" class="btn btn-primary" style="background-color:#2980b9; border:none; padding:0.6rem 1.6rem; font-size:1.1rem; border-radius:8px; box-shadow:0 4px 12px rgba(41,128,185,0.3); cursor:pointer; color:#fff;">
                Submit Review
            </button>
        </form>
    <?php else: ?>
        <div class="alert alert-info text-center" style="background-color:#d1ecf1; color:#0c5460; font-weight:600; border-radius:8px; padding:1rem; font-size:1rem; text-align:center;">
            Please <a href="../Admin_panel/login.php" style="color:#0c5460; font-weight:700; text-decoration:underline;">login</a> to write a review.
        </div>
    <?php endif; ?>

    <!-- Reviews list -->
    <div class="reviews-list">
        <?php if(mysqli_num_rows($reviews_result) > 0): ?>
            <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                <div class="card mb-3 shadow-sm" style="border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); background:#fff; margin-bottom:1rem; transition: transform 0.2s ease, box-shadow 0.3s ease;">
                    <div class="card-body" style="padding:1.5rem 1.8rem;">
                        <h5 class="card-title" style="font-weight:700; font-size:1.25rem; color:#2c3e50; margin-bottom:0.6rem;">
                            <?php echo htmlspecialchars($review['user_name']); ?>
                        </h5>
                        <p class="card-text" style="font-size:1rem; line-height:1.6; color:#555; margin-bottom:1rem;">
                            <?php echo nl2br(htmlspecialchars($review['review'])); ?>
                        </p>
                        <small class="text-muted" style="font-size:0.85rem; color:#888; font-style:italic;">
                            <?php echo date('d M Y, h:i A', strtotime($review['created_at'])); ?>
                        </small>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center" style="text-align:center; color:#777; font-style:italic;">No reviews yet. Be the first to write one!</p>
        <?php endif; ?>
    </div>
</div>

    </main>
	<?php
    include_once "footer.php";
    ?>