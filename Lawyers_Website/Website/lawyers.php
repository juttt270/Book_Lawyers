<?php
include_once('header.php');
include_once('preloder.php');

$name = isset($_GET['search']) ? mysqli_real_escape_string($connection, $_GET['search']) : '';
$city = isset($_GET['city']) ? mysqli_real_escape_string($connection, $_GET['city']) : '';
$speciality = isset($_GET['speciality']) ? mysqli_real_escape_string($connection, $_GET['speciality']) : '';

$where = [];
$where[] = "status = 'approved'";

// Name partial search
if (!empty($name)) {
    $where[] = "(first_name LIKE '%$name%' OR last_name LIKE '%$name%')";
}

// City partial search
if (!empty($city)) {
    $where[] = "city LIKE '%$city%'";
}

// Speciality partial search
if (!empty($speciality)) {
    $where[] = "speciality LIKE '%$speciality%'";
}

$whereClause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT * FROM lawyer $whereClause";
$result = mysqli_query($connection, $query);
?>

<style>
    .lawyer-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        text-align: center;
    }
    .lawyer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .lawyer-image {
        height: 250px;
        object-fit: cover;
        width: 100%;
        border-bottom: 1px solid #ddd;
    }
    .lawyer-info {
        padding: 1rem;
    }
    .lawyer-info h5 {
        font-weight: 600;
        color: #003B73;
    }
    .lawyer-info p {
        margin: 0.3rem 0;
        color: #555;
    }
    .lawyer-info a {
        margin-top: 0.5rem;
    }
</style>

<!-- Slider Area Start -->
<div class="slider-area">
    <div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/law_hero2.jpg">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>Lawyers</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Slider Area End -->

<div class="container mt-5">
   <form method="GET" action="lawyers.php" class="row g-3 mb-5 p-4 rounded shadow-sm bg-light">
    <!-- Search by Name -->
    <div class="col-md-4">
        <label class="form-label fw-semibold">Search by Name</label>
        <input type="text" name="search" class="form-control" placeholder="e.g. Mudassir" value="<?php echo htmlspecialchars($name); ?>">
    </div>

    <!-- Search by City -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">City</label>
        <input type="text" name="city" class="form-control" placeholder="e.g. Lahore" value="<?php echo htmlspecialchars($city); ?>">
    </div>

    <!-- Search by Speciality -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Speciality</label>
        <input type="text" name="speciality" class="form-control" placeholder="e.g. Criminal Lawyer" value="<?php echo htmlspecialchars($speciality); ?>">
    </div>

    <!-- Search Button -->
    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100 fw-semibold">Search</button>
    </div>
</form>


    <!-- Lawyer Cards -->
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="lawyer-card">
                        <img src="../Admin_Panel/images/lawyer/<?php echo $row['image']; ?>" class="lawyer-image" alt="Lawyer Image">
                        <div class="lawyer-info">
                            <h5><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></h5>
                            <p><strong>Speciality:</strong> <?php echo $row['speciality']; ?></p>
                            <p><strong>Experience:</strong> <?php echo $row['practise_Length']; ?></p>
                            <a href="lawyerProfile.php?id=<?php echo $row['lawyer_id']; ?>" class="btn btn-outline-primary btn-sm">See Profile</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-danger">No lawyers found matching your filters.</p>
        <?php endif; ?>
    </div>
</div>

<?php include_once('footer.php'); ?>