<?php
include_once "header.php";
include_once "preloder.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Our Legal Services</title>
  
  <style>
    .hero-section {
  position: relative;
  height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  overflow: hidden;
}

.hero-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background: url('https://static.vecteezy.com/system/resources/previews/027/105/968/large_2x/legal-law-and-justice-concept-open-law-book-with-a-wooden-judges-gavel-in-a-courtroom-or-law-enforcement-office-free-photo.jpg') no-repeat center center/cover;
  filter: blur(4px) brightness(60%);
  z-index: 1;
}

.hero-section .container {
  position: relative;
  z-index: 2;
  color: #fff;
}

.hero-section h1,
.hero-section p {
  text-shadow: 1px 1px 5px rgba(194, 194, 194, 0.8);
}
.practice-img img{
    height:200px;
}

  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <h1 class="display-4 fw-bold">Expert Legal Services</h1>
    <p class="lead">Professional, Confidential, and Committed to Justice</p>
    
  </div>
</section>

 <!-- Legal Practice Area start -->
       <div class="legal-practice-area mt-4 ">
    <div class="container">
        <!-- Section Title -->
        <div class="row ">
            <div class="col-xl-12">
                <div class="section-tittle text-center mb-70">
                    <h2>Legal Practice Area</h2>
                </div>
            </div>
        </div>
        <!-- Practice Areas -->
        <div class="row">
            <!-- START EACH ITEM -->
            <!-- Repeat this block with new data below -->

            

            <?php
include "../Admin_Panel/code.php";
$result = mysqli_query($connection, "SELECT * FROM practice_areas");
while($row = mysqli_fetch_assoc($result)) {
?>
    <div class="col-xl-4 col-lg-4 col-md-6">
        <div class="single-practice mb-30">
            <div class="practice-img">
                <img src="<?php echo $row['image']; ?>" alt="">
            </div>
            <div class="practice-caption">
                <h4><a href="lawyers.php?speciality=<?php echo urlencode($row['speciality']); ?>">
                    <?php echo $row['title']; ?>
                </a></h4>
                <p><?php echo $row['description']; ?></p>
            </div>
        </div>
    </div>
<?php } ?>


           

            <!-- END EACH ITEM -->
        </div>
    </div>
</div>

        <!-- Legal Practice Area End-->




</body>
</html>



<?php
    
    include_once "footer.php";
    ?>