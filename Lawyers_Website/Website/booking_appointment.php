<?php
include_once('../Admin_Panel/code.php');
// session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please Login to book an appointment'); 
        location.assign('../Admin_Panel/login.php?role=admin');
        </script>";
    exit();
}
if (isset($_POST['book_appointment'])) {
    if (!isset($_SESSION['user_id'])) {
        die("User session not set.");
    }

    $user_id = $_SESSION['user_id'];
    $lawyer_id = $_POST['lawyer_id'];
    $client_name = $_POST['client_name'];
    $client_email = $_POST['client_email'];
    $appointment_date = $_POST['appointment_date'];
    $message = $_POST['message'];
    $status = "Pending";

    $insertAppointment = mysqli_query(
        $connection,
        "INSERT INTO appointment_booking (date, description, client_name, client_email, status , user_id , law_id)
         VALUES ('$appointment_date', '$message', '$client_name', '$client_email', '$status' , '$user_id' , '$lawyer_id')"
    );

    if ($insertAppointment) {
        echo "<script>alert('Appointment booked successfully!'); 
        location.assign('lawyerProfile.php?id=$lawyer_id');
        </script>";
    } else {
        // echo "Failed to insert: " . mysqli_error($connection);

    }
} else {
    echo "<script>alert('Invalid request.'); location.assign('lawyers.php');</script>";
    exit();
}

?>