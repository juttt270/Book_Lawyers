<?php
include_once "code.php";
include_once "security.php";

// if (!isset($_SESSION['A_id'])) {
//     header("Location:login.php");
//     exit();
// }

$admini_id = $_SESSION['A_id'];
$message = "";

// Form submit check
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password from database
    $query = "SELECT password FROM user WHERE role = 'admin'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $saved_password = $row['password'];

        // Compare current password
        if ($current_password == $saved_password) {
            if ($new_password == $confirm_password) {
                // Update password
                $update_query = "UPDATE user SET password = '$new_password' WHERE role = 'admin'";
                if (mysqli_query($connection, $update_query)) {
                    $message = "<div class='alert alert-success'>Password changed successfully.</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Error updating password.</div>";
                }
            } else {
                $message = "<div class='alert alert-warning'>New password and confirm password do not match.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Current password is incorrect.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f1f1;
        }
        .content {
            margin-top:80px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="content text-center">
    <div class="container mt-4">
        <h3>🔐 Change Password</h3>
        <?php echo $message; ?>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>