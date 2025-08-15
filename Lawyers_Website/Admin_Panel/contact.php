<?php
include_once('code.php');
include_once('security.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages</title>
    
 
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .page-title {
            font-size: 28px;
            color: #1e2a38;
            margin-bottom: 20px;
            border-left: 5px solid #0d6efd;
            padding-left: 15px;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #eef2f7;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .table-avatar .user-name {
            font-weight: 600;
            color: #333;
        }
        .desc-info {
            color: #555;
        }
        .card {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5 mt-5">
    <div class="card p-4">
        <h3 class="page-title"><i class="fas fa-envelope-open-text me-2 text-dark"></i> Contact Messages</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contact_q = "SELECT * FROM contact_form ORDER BY id DESC";
                    $contact_run = mysqli_query($connection, $contact_q);
                    foreach ($contact_run as $contact_row) {
                    ?>
                    <tr>
                        <td>#<?php echo $contact_row['id']; ?></td>
                        <td><i class="fas fa-envelope me-1 text-dark"></i> <?php echo $contact_row['email']; ?></td>
                        <td class="desc-info"><?php echo $contact_row['message']; ?></td>
                        <td class="user-name"><?php echo $contact_row['subject']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



</body>
</html>
